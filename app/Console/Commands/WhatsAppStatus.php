<?php

namespace App\Console\Commands;

use App\Models\Devotee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WhatsAppStatus extends Command
{
    protected $signature = 'whatsapp:status';

    protected $description = 'Show WhatsApp registration and pass delivery counts';

    public function handle()
    {
        $max = (int) config('whatsapp.max_attempts', 10);
        $linked = Devotee::whereNotNull('wa_reg_no');

        $this->table(['Metric', 'Count'], [
            ['WhatsApp registrations (total)', (clone $linked)->count()],
            ['  created by bot', (clone $linked)->where('source', 'whatsapp')->count()],
            ['  linked to website registration', (clone $linked)->whereNull('source')->count()],
            ['  details completed on pass page', (clone $linked)->where('source', 'whatsapp')->where('details_completed', 1)->count()],
            ['Passes sent', (clone $linked)->whereNotNull('pass_sent_at')->count()],
            ['Passes pending / retrying', (clone $linked)->whereNull('pass_sent_at')->where('pass_attempts', '<', $max)->count()],
            ['Passes given up (see pass_last_error)', (clone $linked)->whereNull('pass_sent_at')->where('pass_attempts', '>=', $max)->count()],
        ]);

        $last = json_decode((string) DB::table('app_state')->where('key', 'wa_last_run')->value('value'), true);
        $lastOk = DB::table('app_state')->where('key', 'wa_last_ok_run')->value('value');
        if ($last) {
            $ago = \Carbon\Carbon::parse($last['at'])->diffForHumans();
            $this->line("Last run: {$last['at']} ({$ago}, {$last['seconds']}s) — " . ($last['ok'] ? 'OK' : 'FAILED (see laravel.log)'));
            $this->line('  ' . collect($last['stats'])->map(fn ($v, $k) => "$k=$v")->implode(' '));
            if (!$last['ok']) {
                $this->line('Last successful run: ' . ($lastOk ?? 'never'));
            }
            if (\Carbon\Carbon::parse($last['at'])->lt(now()->subMinutes(5))) {
                $this->warn('No run in the last 5 minutes: check that the cron job is installed (crontab -l).');
            }
        } else {
            $this->line('Last run: never');
        }

        $only = config('whatsapp.send_only_to');
        $this->line('Sending enabled: ' . (config('whatsapp.enabled') ? 'yes' : 'no'));
        $this->line('Send mode: ' . ($only ? 'TEST (only ' . implode(', ', $only) . ')' : 'ALL pending registrants'));
        $this->line('Cursor (nextSince): ' . (DB::table('app_state')->where('key', 'wa_next_since')->value('value') ?? '(none)'));

        $errors = (clone $linked)->whereNotNull('pass_last_error')->whereNull('pass_sent_at')
            ->latest('pass_last_attempt_at')->limit(10)
            ->get(['unique_number', 'wa_reg_no', 'pass_attempts', 'pass_last_error']);
        if ($errors->count()) {
            $this->table(['Reg no', 'Bot regNo', 'Attempts', 'Last error'], $errors->toArray());
        }
        return 0;
    }
}
