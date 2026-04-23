<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Appointment;
use App\Models\Branch;
use Carbon\Carbon;

class QueueManagementService
{
    public function addToQueue(Appointment $appointment): Queue
    {
        $nextNumber = $this->getNextQueueNumber($appointment->branch_id);

        $queue = Queue::create([
            'queue_number' => $nextNumber,
            'appointment_id' => $appointment->id,
            'customer_id' => $appointment->customer_id,
            'staff_id' => $appointment->staff_id,
            'branch_id' => $appointment->branch_id,
            'status' => 'waiting',
            'check_in_time' => now(),
            'queue_date' => now()->toDateString(),
            'estimated_wait_minutes' => $this->estimateWaitTime($appointment->branch_id),
        ]);

        return $queue;
    }

    public function addWalkIn(array $data): Queue
    {
        $nextNumber = $this->getNextQueueNumber($data['branch_id']);

        return Queue::create([
            'queue_number' => $nextNumber,
            'customer_id' => $data['customer_id'],
            'staff_id' => $data['staff_id'] ?? null,
            'branch_id' => $data['branch_id'],
            'status' => 'waiting',
            'check_in_time' => now(),
            'queue_date' => now()->toDateString(),
            'estimated_wait_minutes' => $this->estimateWaitTime($data['branch_id']),
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function callNext(string $branchId, ?string $staffId = null): ?Queue
    {
        $query = Queue::where('branch_id', $branchId)
            ->where('queue_date', now()->toDateString())
            ->where('status', 'waiting')
            ->orderBy('priority', 'desc')
            ->orderBy('queue_number');

        if ($staffId) {
            $query->where('staff_id', $staffId);
        }

        $next = $query->first();

        if ($next) {
            $next->update([
                'status' => 'serving',
                'start_service_time' => now(),
                'staff_id' => $staffId ?? $next->staff_id,
            ]);
        }

        return $next;
    }

    public function completeService(Queue $queue): void
    {
        $queue->update([
            'status' => 'completed',
            'end_service_time' => now(),
        ]);

        if ($queue->appointment) {
            $queue->appointment->update(['status' => 'completed']);
        }
    }

    public function skipCustomer(Queue $queue): void
    {
        $queue->update(['status' => 'skipped']);
    }

    public function cancelQueue(Queue $queue): void
    {
        $queue->update(['status' => 'cancelled']);
    }

    public function getNextQueueNumber(string $branchId): int
    {
        $lastNumber = Queue::where('branch_id', $branchId)
            ->where('queue_date', now()->toDateString())
            ->max('queue_number');

        return ($lastNumber ?? 0) + 1;
    }

    public function estimateWaitTime(string $branchId): int
    {
        $waitingCount = Queue::where('branch_id', $branchId)
            ->where('queue_date', now()->toDateString())
            ->where('status', 'waiting')
            ->count();

        $avgServiceTime = 15; // Default average service time in minutes
        return $waitingCount * $avgServiceTime;
    }

    public function getBranchQueueStats(string $branchId): array
    {
        $today = now()->toDateString();

        return [
            'waiting' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'waiting')->count(),
            'serving' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'serving')->count(),
            'completed' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'completed')->count(),
            'skipped' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'skipped')->count(),
            'total' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->count(),
        ];
    }

    public function resetDailyQueues(): int
    {
        $yesterday = now()->subDay()->toDateString();

        return Queue::where('queue_date', '<=', $yesterday)
            ->where('status', 'waiting')
            ->update(['status' => 'cancelled']);
    }
}