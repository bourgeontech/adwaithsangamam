<?php

namespace App\Console\Commands;

use App\Models\Devotee;
use Illuminate\Console\Command;

class ResendWhatsAppPass extends Command
{
    protected $signature = 'whatsapp:resend {number : unique_number (KSMT…AS) or WhatsApp regNo (AS-…)}';

    protected $description = 'Queue a WhatsApp pass to be sent again on the next sync run';

    public function handle()
    {
        $n = $this->argument('number');
        $devotee = Devotee::where('unique_number', $n)->orWhere('wa_reg_no', $n)->first();

        if (!$devotee || !$devotee->wa_reg_no) {
            $this->error('No WhatsApp-linked devotee found for ' . $n);
            return 1;
        }

        $devotee->update(['pass_sent_at' => null, 'pass_attempts' => 0, 'pass_last_attempt_at' => null, 'pass_last_error' => null]);
        $this->info("Pass for {$devotee->unique_number} ({$devotee->name}) will be sent on the next run.");
        return 0;
    }
}
