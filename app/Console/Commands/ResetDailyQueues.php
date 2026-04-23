<?php

namespace App\Console\Commands;

use App\Services\QueueManagementService;
use Illuminate\Console\Command;

class ResetDailyQueues extends Command
{
    protected $signature = 'queue:reset-daily';
    protected $description = 'Cancel leftover waiting queue entries from previous days';

    public function handle(QueueManagementService $queueService): int
    {
        $this->info('Resetting daily queues...');

        $cancelled = $queueService->resetDailyQueues();

        $this->info("Done! {$cancelled} stale queue entries cancelled.");

        return self::SUCCESS;
    }
}