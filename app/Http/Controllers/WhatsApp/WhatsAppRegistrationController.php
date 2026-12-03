<?php

namespace App\Http\Controllers\WhatsApp;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\DevoteeAddress;
use App\Services\WhatsAppPartnerClient;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Pulls registrations from the WhatsApp bot partner API into `devotees`,
 * generates their QR + public pass link, and asks the bot to deliver it.
 *
 * Completely separate from the website registration flow: nothing here is
 * called by RegistrationController / DevoteeAuthController, and the rules
 * it needs (registration number, QR) are copied rather than shared.
 */
class WhatsAppRegistrationController extends Controller
{
    const CURSOR_KEY = 'wa_next_since';
    const RETRY_KEY  = 'wa_retry_records';

    /** Bot category name => stored devotees.attending_for */
    const CATEGORY_MAP = [
        'koti namarchana'    => 'Koti Namarchana',
        'koti kumkumarchana' => 'Soundarya Lahari Parayanam',
    ];

    private WhatsAppPartnerClient $client;
    private array $stats = [];
    private $log = null;

    public function __construct(WhatsAppPartnerClient $client)
    {
        $this->client = $client;
    }

    /**
     * @param bool          $send    also deliver pending passes
     * @param bool          $dryRun  fetch and report only; no DB writes, no sends
     * @param callable|null $log     fn(string $level, string $msg) for console output
     */
    public function sync(bool $send = true, bool $dryRun = false, ?callable $log = null): array
    {
        $this->log = $log;
        $this->stats = [
            'fetched' => 0, 'created' => 0, 'linked' => 0, 'updated' => 0,
            'unchanged' => 0, 'failed' => 0, 'sent' => 0, 'send_failed' => 0,
        ];

        if (!config('whatsapp.api_key')) {
            $this->say('error', 'WA_PARTNER_API_KEY is not set; skipping.');
            return $this->stats;
        }

        $startedAt = now();
        $ok = $this->pull($dryRun); // false = unauthorized or API down; already logged

        if ($ok && $send && !$dryRun) {
            $this->sendPending();
        }

        if (!$dryRun) {
            $this->recordRun($startedAt, $ok);
        }

        return $this->stats;
    }

    /**
     * Remember the last run (shown by whatsapp:status) and log a one-line
     * summary whenever something happened, so cron activity is traceable.
     */
    private function recordRun($startedAt, bool $ok): void
    {
        $summary = collect($this->stats)->map(fn ($v, $k) => "$k=$v")->implode(' ');
        $this->setState('wa_last_run', json_encode([
            'at'       => $startedAt->toDateTimeString(),
            'seconds'  => $startedAt->diffInSeconds(now()),
            'ok'       => $ok,
            'stats'    => $this->stats,
        ]));
        if ($ok) {
            $this->setState('wa_last_ok_run', $startedAt->toDateTimeString());
        }

        $busy = $this->stats['created'] + $this->stats['linked'] + $this->stats['updated']
              + $this->stats['failed'] + $this->stats['sent'] + $this->stats['send_failed'];
        if ($busy > 0 || !$ok) {
            Log::info('[whatsapp:sync] run ' . ($ok ? 'ok' : 'FAILED') . ': ' . $summary);
        }
    }

    /* =========================================================
       PULL
    ========================================================= */

    private function pull(bool $dryRun): bool
    {
        // Records that failed on an earlier run get another chance first.
        if (!$dryRun) {
            $this->retryFailedRecords();
        }

        $since = $this->state(self::CURSOR_KEY);
        $pages = 0;

        do {
            $res  = $this->client->registrations($since, (int) config('whatsapp.page_limit', 500));
            $body = $res['body'];

            if ($res['status'] === 401) {
                $this->say('critical', 'Partner API rejected the key (401 unauthorized).');
                return false;
            }
            if ($res['status'] !== 200 || empty($body['ok'])) {
                $this->say('error', "Fetching registrations failed (HTTP {$res['status']}): "
                    . ($body['error'] ?? '') . ' ' . ($body['message'] ?? ''));
                return false;
            }

            $records = $body['registrations'] ?? [];
            $this->stats['fetched'] += count($records);

            foreach ($records as $record) {
                if ($dryRun) {
                    $this->say('info', sprintf('[dry-run] %s %s %s %s x%s',
                        $record['regNo'] ?? '?', $record['mobile'] ?? '?', $record['name'] ?? '?',
                        $record['category'] ?? '?', $record['headCount'] ?? '?'));
                    continue;
                }
                if (!$this->processRecord($record)) {
                    $this->queueRetry($record);
                }
            }

            $next = $body['nextSince'] ?? null;
            if (!$dryRun && $next) {
                $this->setState(self::CURSOR_KEY, $next);
            }
            if ($next) {
                $since = $next;
            }
            $pages++;
        } while (!empty($body['more']) && $pages < (int) config('whatsapp.max_pages', 20));

        return true;
    }

    /** Upsert one bot record. Returns false on failure (it will be retried). */
    private function processRecord(array $r): bool
    {
        $regNo = trim((string) ($r['regNo'] ?? ''));

        try {
            $attendingFor = self::CATEGORY_MAP[strtolower(trim((string) ($r['category'] ?? '')))] ?? null;
            $mobile       = $this->localMobile((string) ($r['mobile'] ?? ''));
            $name         = $this->cleanName((string) ($r['name'] ?? ''));
            $headCount    = max(1, (int) ($r['headCount'] ?? 1));
            $changedAt    = $this->parseTime($r['changedAt'] ?? $r['registeredAt'] ?? null);

            if ($regNo === '' || !$attendingFor || $mobile === '' || $name === '') {
                $this->say('warning', "Skipping invalid record: " . json_encode($r));
                $this->stats['failed']++;
                return true; // malformed data won't fix itself; don't retry
            }

            $devotee = DB::transaction(function () use ($regNo, $attendingFor, $mobile, $name, $headCount, $changedAt) {

                // 1) Already synced before
                $devotee = Devotee::where('wa_reg_no', $regNo)->lockForUpdate()->first();

                if ($devotee) {
                    if ($devotee->wa_changed_at && $changedAt && Carbon::parse($devotee->wa_changed_at)->gte($changedAt)) {
                        $this->stats['unchanged']++;
                        return $devotee;
                    }

                    $changes = ['head_count' => $headCount, 'wa_changed_at' => $changedAt];
                    // Only overwrite the name on rows the bot created; web rows keep their own data.
                    if ($devotee->source === 'whatsapp') {
                        $changes['name'] = $name;
                    }

                    $nameChanged  = isset($changes['name']) && $changes['name'] !== $devotee->name;
                    $countChanged = (int) $devotee->head_count !== $headCount;

                    $devotee->update($changes);

                    if ($nameChanged) {
                        $this->generateQr($devotee);
                    }
                    // Edited after the pass went out: send the corrected pass again.
                    if (($nameChanged || $countChanged) && $devotee->pass_sent_at) {
                        $devotee->update(['pass_sent_at' => null, 'pass_attempts' => 0, 'pass_last_error' => null]);
                    }

                    $this->stats['updated']++;
                    return $devotee;
                }

                // 2) Same person already registered on the website for this programme: link it
                $devotee = Devotee::where('mobile', $mobile)
                    ->where('attending_for', $attendingFor)
                    ->whereNull('wa_reg_no')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if ($devotee) {
                    $devotee->update([
                        'wa_reg_no'     => $regNo,
                        'head_count'    => $headCount,
                        'wa_changed_at' => $changedAt,
                    ]);
                    $this->stats['linked']++;
                    return $devotee;
                }

                // 3) New devotee
                $devotee = $this->createDevotee($regNo, $attendingFor, $mobile, $name, $headCount, $changedAt);
                $this->stats['created']++;
                return $devotee;
            });

            // Outside the transaction: network calls / file writes
            if (!$devotee->qr_code || !file_exists(public_path($devotee->qr_code))) {
                $this->generateQr($devotee);
            }
            $this->ensurePassToken($devotee);

            return true;
        } catch (Throwable $e) {
            $this->stats['failed']++;
            $this->say('error', "Record {$regNo} failed: " . $e->getMessage());
            return false;
        }
    }

    private function createDevotee(string $regNo, string $attendingFor, string $mobile, string $name, int $headCount, $changedAt): Devotee
    {
        $data = [
            'attending_for'     => $attendingFor,
            'name'              => $name,
            'mobile'            => $mobile,
            // age/gender are NOT NULL in the table; placeholders until the
            // devotee completes their details on the public pass page.
            'age'               => 0,
            'gender'            => $attendingFor === 'Soundarya Lahari Parayanam' ? 'Female' : 'Other',
            'status'            => 1,
            'slot_location'     => 'Ground',
            'source'            => 'whatsapp',
            'wa_reg_no'         => $regNo,
            'head_count'        => $headCount,
            'wa_changed_at'     => $changedAt,
            'details_completed' => 0,
        ];
        if ($attendingFor === 'Koti Namarchana') {
            $data['time_slot'] = '10:00-12:00 pm'; // same fixed slot the website assigns
        }

        // Registration number uses the website's rule (latest id + 99).
        // Retry if a concurrent website registration took the same number.
        for ($attempt = 1; ; $attempt++) {
            $data['unique_number'] = $this->nextUniqueNumber($attempt - 1);
            try {
                $devotee = Devotee::create($data);
                break;
            } catch (QueryException $e) {
                $isDuplicate = ($e->errorInfo[1] ?? null) == 1062 && str_contains($e->getMessage(), 'unique_number');
                if (!$isDuplicate || $attempt >= 5) {
                    throw $e;
                }
            }
        }

        DevoteeAddress::create([
            'devotee_id' => $devotee->id,
            'state'      => 'Telangana',
        ]);

        return $devotee;
    }

    /** Copy of the website rule in RegistrationController::store (KSMT + 5 digits + AS). */
    private function nextUniqueNumber(int $bump = 0): string
    {
        $last   = Devotee::latest('id')->first();
        $number = ($last ? $last->id + 99 : 99) + $bump;
        return 'KSMT' . str_pad($number, 5, '0', STR_PAD_LEFT) . 'AS';
    }

    /**
     * Copy of the website QR generation: same payload and file location, so
     * the entry scanner (which reads the first "|" segment) works unchanged.
     */
    public function generateQr(Devotee $devotee): bool
    {
        $qrContent   = urlencode($devotee->unique_number . '|' . $devotee->name . '|' . $devotee->mobile . '|' . $devotee->attending_for);
        $qrFileName  = 'qr_' . $devotee->unique_number . '.png';
        $qrDirectory = public_path('uploads/qrcodes');

        if (!file_exists($qrDirectory)) {
            mkdir($qrDirectory, 0755, true);
        }

        $ctx = stream_context_create(['http' => ['timeout' => 15]]);
        $qrImageData = @file_get_contents('https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . $qrContent, false, $ctx);

        if ($qrImageData === false || strlen($qrImageData) < 100) {
            $this->say('warning', "QR generation failed for {$devotee->unique_number}; will retry.");
            return false;
        }

        file_put_contents($qrDirectory . '/' . $qrFileName, $qrImageData);
        $devotee->update(['qr_code' => 'uploads/qrcodes/' . $qrFileName]);
        return true;
    }

    public function ensurePassToken(Devotee $devotee): string
    {
        if (!$devotee->pass_token) {
            do {
                $token = Str::random(32);
            } while (Devotee::where('pass_token', $token)->exists());
            $devotee->update(['pass_token' => $token]);
        }
        return $devotee->pass_token;
    }

    /* =========================================================
       SEND
    ========================================================= */

    private function sendPending(): void
    {
        $base = config('whatsapp.public_base_url');
        if (!config('whatsapp.enabled')) {
            $this->say('info', 'WA_SYNC_ENABLED is false; not sending passes.');
            return;
        }
        if (!Str::startsWith($base, 'https://')) {
            $this->say('warning', 'WA_PUBLIC_BASE_URL is not an https URL; WhatsApp cannot download the QR, so passes are not sent.');
            return;
        }

        $maxAttempts = (int) config('whatsapp.max_attempts', 10);
        $retryBefore = now()->subMinutes((int) config('whatsapp.retry_after_min', 5));

        $query = Devotee::whereNotNull('wa_reg_no')
            ->whereNull('pass_sent_at')
            ->where('pass_attempts', '<', $maxAttempts)
            ->where(function ($q) use ($retryBefore) {
                $q->whereNull('pass_last_attempt_at')->orWhere('pass_last_attempt_at', '<', $retryBefore);
            });

        // Test mode: only send to the allowlisted numbers (WA_SEND_ONLY_TO).
        if ($only = config('whatsapp.send_only_to')) {
            $query->whereIn('mobile', $only);
            $this->say('info', 'Test mode: sending only to ' . count($only) . ' number(s): ' . implode(', ', $only));
        }

        $pending = $query->orderBy('id')
            ->limit((int) config('whatsapp.send_batch', 300))
            ->get();

        foreach ($pending as $devotee) {
            if (!$devotee->qr_code || !file_exists(public_path($devotee->qr_code))) {
                if (!$this->generateQr($devotee)) {
                    continue;
                }
            }
            $token = $this->ensurePassToken($devotee);

            $res = $this->client->sendPass(
                $this->intlMobile($devotee->mobile),
                $devotee->attending_for === 'Koti Namarchana' ? 'namarchana' : 'kumkumarchana',
                $base . '/' . ltrim($devotee->qr_code, '/'),
                $base . '/pass/' . $token
            );
            $body = $res['body'];

            if ($res['status'] === 200 && !empty($body['ok'])) {
                $devotee->update([
                    'pass_sent_at'         => now(),
                    'pass_last_attempt_at' => now(),
                    'pass_last_error'      => null,
                ]);
                $this->stats['sent']++;
            } elseif ($res['status'] === 401) {
                $this->say('critical', 'Partner API rejected the key (401) while sending passes.');
                return;
            } else {
                $error = trim(($body['error'] ?? 'http_' . $res['status']) . ' '
                    . (isset($body['metaCode']) ? "[{$body['metaCode']}] " : '') . ($body['message'] ?? ''));
                $permanent = in_array($res['status'], [400, 404], true);

                $devotee->update([
                    'pass_attempts'        => $permanent ? $maxAttempts : $devotee->pass_attempts + 1,
                    'pass_last_attempt_at' => now(),
                    'pass_last_error'      => mb_substr($error, 0, 255),
                ]);
                $this->stats['send_failed']++;
                $this->say('warning', "Pass for {$devotee->unique_number} ({$devotee->wa_reg_no}) failed: {$error}");
            }

            usleep(60000); // stay well under the 20 passes/second limit
        }
    }

    /* =========================================================
       HELPERS
    ========================================================= */

    /** 919876543210 -> 9876543210 (the portal stores 10-digit Indian numbers). */
    private function localMobile(string $mobile): string
    {
        $digits = preg_replace('/\D/', '', $mobile);
        if (strlen($digits) === 12 && Str::startsWith($digits, '91')) {
            return substr($digits, 2);
        }
        return $digits;
    }

    /**
     * devotees.name is 3-byte utf8, so emoji / 4-byte symbols would make the
     * insert fail. Strip them (the WhatsApp caption still uses the bot's name).
     */
    private function cleanName(string $name): string
    {
        $name = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $name) ?? '';
        $name = trim(preg_replace('/\s+/u', ' ', $name));
        if ($name === '' || !preg_match('/[\p{L}\p{N}]/u', $name)) {
            $name = 'Devotee';
        }
        return mb_substr($name, 0, 150);
    }

    private function intlMobile(string $mobile): string
    {
        $digits = preg_replace('/\D/', '', $mobile);
        return strlen($digits) === 10 ? '91' . $digits : $digits;
    }

    private function parseTime($value): ?Carbon
    {
        if (!$value) {
            return null;
        }
        try {
            // The DB column stores whole seconds; drop the API's milliseconds
            // so an unchanged record compares equal to what we saved.
            return Carbon::parse($value)->setTimezone(config('app.timezone'))->startOfSecond();
        } catch (Throwable $e) {
            return null;
        }
    }

    private function retryFailedRecords(): void
    {
        $queue = json_decode((string) $this->state(self::RETRY_KEY), true) ?: [];
        if (!$queue) {
            return;
        }
        $remaining = [];
        foreach ($queue as $item) {
            if (!$this->processRecord($item['record'])) {
                $item['tries'] = ($item['tries'] ?? 1) + 1;
                if ($item['tries'] < 10) {
                    $remaining[] = $item;
                } else {
                    $this->say('error', 'Giving up on record ' . ($item['record']['regNo'] ?? '?'));
                }
            }
        }
        $this->setState(self::RETRY_KEY, json_encode($remaining));
    }

    private function queueRetry(array $record): void
    {
        $queue = json_decode((string) $this->state(self::RETRY_KEY), true) ?: [];
        $queue = array_values(array_filter($queue, fn ($i) => ($i['record']['regNo'] ?? null) !== ($record['regNo'] ?? null)));
        $queue[] = ['record' => $record, 'tries' => 1];
        $this->setState(self::RETRY_KEY, json_encode($queue));
    }

    public function state(string $key): ?string
    {
        return DB::table('app_state')->where('key', $key)->value('value');
    }

    public function setState(string $key, ?string $value): void
    {
        DB::table('app_state')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now()]);
    }

    private function say(string $level, string $message): void
    {
        Log::channel(config('logging.default'))->{$level === 'critical' ? 'critical' : $level}('[whatsapp:sync] ' . $message);
        if ($this->log) {
            ($this->log)($level, $message);
        }
    }
}
