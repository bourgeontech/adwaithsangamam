<?php

namespace App\Console\Commands;

use App\Http\Controllers\WhatsApp\WhatsAppRegistrationController;
use App\Models\Devotee;
use App\Services\WhatsAppPartnerClient;
use Illuminate\Console\Command;

/**
 * Test helper: send ONE pass right now, outside the normal sync queue.
 * Does not mark the pass as sent, so the regular sync is unaffected.
 */
class SendOneWhatsAppPass extends Command
{
    protected $signature = 'whatsapp:send-one
                            {number : WhatsApp regNo (AS-…), unique_number (KSMT…AS) or 10-digit mobile}
                            {--hosted : Use this site\'s hosted QR file instead of a direct QR-generator link}';

    protected $description = 'Send a single WhatsApp pass immediately (for testing / scanner checks)';

    public function handle(WhatsAppPartnerClient $client, WhatsAppRegistrationController $wa)
    {
        $n = trim($this->argument('number'));
        $devotee = Devotee::whereNotNull('wa_reg_no')
            ->where(fn ($q) => $q->where('wa_reg_no', $n)->orWhere('unique_number', $n)->orWhere('mobile', preg_replace('/^91(\d{10})$/', '$1', $n)))
            ->orderBy('id')
            ->first();

        if (!$devotee) {
            $this->error("No WhatsApp registration found for {$n}. Passes can only go to numbers that registered through the bot.");
            return 1;
        }

        $base  = config('whatsapp.public_base_url');
        $token = $wa->ensurePassToken($devotee);

        // Same payload as the stored QR; the scanner reads the first "|" segment.
        $payload = $devotee->unique_number . '|' . $devotee->name . '|' . $devotee->mobile . '|' . $devotee->attending_for;
        $qrUrl = $this->option('hosted')
            ? $base . '/' . ltrim((string) $devotee->qr_code, '/')
            : 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&format=png&data=' . rawurlencode($payload);
        $passUrl = $base . '/pass/' . $token;
        $mobile  = strlen($devotee->mobile) === 10 ? '91' . $devotee->mobile : $devotee->mobile;

        $this->line("Devotee : {$devotee->name} ({$devotee->unique_number}, {$devotee->wa_reg_no})");
        $this->line("Mobile  : {$mobile}");
        $this->line("QR data : {$payload}");
        $this->line("QR url  : {$qrUrl}");
        $this->line("Pass url: {$passUrl}");

        $res = $client->sendPass(
            $mobile,
            $devotee->attending_for === 'Koti Namarchana' ? 'namarchana' : 'kumkumarchana',
            $qrUrl,
            $passUrl
        );

        $this->line("HTTP {$res['status']}: " . json_encode($res['body'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return ($res['status'] === 200 && !empty($res['body']['ok'])) ? 0 : 1;
    }
}
