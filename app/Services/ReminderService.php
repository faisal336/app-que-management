<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReminderService
{
    public function scheduleAppointmentReminders(Appointment $appointment): void
    {
        $appointmentDateTime = Carbon::parse(
            $appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->start_time
        );

        // 24-hour reminder
        if ($appointmentDateTime->copy()->subDay()->isFuture()) {
            Reminder::create([
                'appointment_id' => $appointment->id,
                'customer_id' => $appointment->customer_id,
                'type' => 'sms',
                'status' => 'pending',
                'scheduled_at' => $appointmentDateTime->copy()->subDay(),
                'message' => "Reminder: You have an appointment tomorrow at {$appointment->start_time}. Ref: {$appointment->appointment_number}",
            ]);
        }

        // 1-hour reminder
        if ($appointmentDateTime->copy()->subHour()->isFuture()) {
            Reminder::create([
                'appointment_id' => $appointment->id,
                'customer_id' => $appointment->customer_id,
                'type' => 'whatsapp',
                'status' => 'pending',
                'scheduled_at' => $appointmentDateTime->copy()->subHour(),
                'message' => "Your appointment is in 1 hour at {$appointment->start_time}. Ref: {$appointment->appointment_number}",
            ]);
        }
    }

    public function sendPendingReminders(): int
    {
        $reminders = Reminder::due()->with(['appointment', 'customer'])->get();
        $sent = 0;

        foreach ($reminders as $reminder) {
            try {
                $this->dispatchReminder($reminder);
                $reminder->update(['status' => 'sent', 'sent_at' => now()]);
                $sent++;
            } catch (\Exception $e) {
                $reminder->update(['status' => 'failed']);
                Log::error("Failed to send reminder {$reminder->id}: {$e->getMessage()}");
            }
        }

        return $sent;
    }

    private function dispatchReminder(Reminder $reminder): void
    {
        // Dispatch based on type - extend with actual SMS/WhatsApp providers
        match ($reminder->type) {
            'sms' => $this->sendSms($reminder),
            'whatsapp' => $this->sendWhatsApp($reminder),
            'email' => $this->sendEmail($reminder),
        };
    }

    private function sendSms(Reminder $reminder): void
    {
        // Integration point for SMS providers (Twilio, Vonage, etc.)
        Log::info("SMS Reminder sent to {$reminder->customer->phone}: {$reminder->message}");
    }

    private function sendWhatsApp(Reminder $reminder): void
    {
        // Integration point for WhatsApp Business API
        Log::info("WhatsApp Reminder sent to {$reminder->customer->phone}: {$reminder->message}");
    }

    private function sendEmail(Reminder $reminder): void
    {
        // Integration point for email
        Log::info("Email Reminder sent to {$reminder->customer->email}: {$reminder->message}");
    }
}