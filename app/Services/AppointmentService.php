<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AppointmentService
{
    public function __construct(
        private QueueManagementService $queueService,
        private ReminderService $reminderService,
    ) {}

    public function createAppointment(array $data): Appointment
    {
        $services = Service::whereIn('id', $data['services'])->get();
        $totalDuration = $services->sum('duration');
        $totalAmount = $services->sum('price');

        $startTime = Carbon::parse($data['start_time']);
        $endTime = $startTime->copy()->addMinutes($totalDuration);

        $appointment = Appointment::create([
            'customer_id' => $data['customer_id'],
            'staff_id' => $data['staff_id'] ?? null,
            'branch_id' => $data['branch_id'],
            'appointment_date' => $data['appointment_date'],
            'start_time' => $startTime->format('H:i'),
            'end_time' => $endTime->format('H:i'),
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'source' => $data['source'] ?? 'online',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($services as $service) {
            $appointment->services()->attach($service->id, [
                'price' => $service->price,
                'duration' => $service->duration,
            ]);
        }

        // Book time slots
        if ($appointment->staff_id) {
            $this->bookTimeSlots($appointment);
        }

        // Schedule reminders
        $this->reminderService->scheduleAppointmentReminders($appointment);

        return $appointment;
    }

    public function updateStatus(Appointment $appointment, string $status): Appointment
    {
        $appointment->update(['status' => $status]);

        if ($status === 'confirmed') {
            $this->queueService->addToQueue($appointment);
        }

        if ($status === 'cancelled') {
            $this->releaseTimeSlots($appointment);
            $appointment->reminders()->where('status', 'pending')->update(['status' => 'cancelled']);
        }

        return $appointment;
    }

    public function getAvailableSlots(string $branchId, string $staffId, string $date, int $duration): Collection
    {
        return TimeSlot::where('branch_id', $branchId)
            ->where('user_id', $staffId)
            ->where('slot_date', $date)
            ->where('is_available', true)
            ->where('is_booked', false)
            ->orderBy('start_time')
            ->get();
    }

    private function bookTimeSlots(Appointment $appointment): void
    {
        TimeSlot::where('branch_id', $appointment->branch_id)
            ->where('user_id', $appointment->staff_id)
            ->where('slot_date', $appointment->appointment_date)
            ->where('start_time', '>=', $appointment->start_time)
            ->where('end_time', '<=', $appointment->end_time)
            ->update([
                'is_booked' => true,
                'appointment_id' => $appointment->id,
            ]);
    }

    private function releaseTimeSlots(Appointment $appointment): void
    {
        TimeSlot::where('appointment_id', $appointment->id)
            ->update([
                'is_booked' => false,
                'is_available' => true,
                'appointment_id' => null,
            ]);
    }
}