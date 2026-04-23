<?php

namespace App\Console\Commands;

use App\Services\ReminderService;
use Illuminate\Console\Command;

class SendDailyReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Send pending appointment reminders (SMS, WhatsApp, Email)';

    public function handle(ReminderService $reminderService): int
    {
        $this->info('Sending pending reminders...');

        $sent = $reminderService->sendPendingReminders();

        $this->info("Done! {$sent} reminders sent.");

        return self::SUCCESS;
    }
}