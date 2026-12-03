<?php

namespace App\Console\Commands;

use App\Http\Controllers\WhatsApp\WhatsAppRegistrationController;
use Illuminate\Console\Command;

class SyncWhatsAppRegistrations extends Command
{
    protected $signature = 'whatsapp:sync
                            {--dry-run : Fetch and list registrations without saving or sending}
                            {--no-send : Save registrations but do not send passes}
                            {--reset-cursor : Forget the saved position and fetch everything again}';

    protected $description = 'Import WhatsApp bot registrations into devotees and send their QR passes';

    public function handle(WhatsAppRegistrationController $sync)
    {
        // Prevent overlapping runs (cron + manual) with a simple file lock.
        $lockFile = storage_path('framework/whatsapp-sync.lock');
        $fp = fopen($lockFile, 'c');
        if (!$fp || !flock($fp, LOCK_EX | LOCK_NB)) {
            $this->warn('Another whatsapp:sync run is in progress; exiting.');
            return 0;
        }

        try {
            if ($this->option('reset-cursor')) {
                $sync->setState(WhatsAppRegistrationController::CURSOR_KEY, null);
                $this->info('Cursor reset.');
            }

            $stats = $sync->sync(
                !$this->option('no-send'),
                (bool) $this->option('dry-run'),
                function (string $level, string $message) {
                    if (in_array($level, ['error', 'critical'])) {
                        $this->error($message);
                    } elseif ($level === 'warning') {
                        $this->warn($message);
                    } elseif ($this->getOutput()->isVerbose() || $this->option('dry-run')) {
                        $this->line($message);
                    }
                }
            );

            $this->line(collect($stats)->map(fn ($v, $k) => "$k=$v")->implode(' '));
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }

        return 0;
    }
}
