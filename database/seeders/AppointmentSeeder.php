<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Service;
use App\Models\User;
use App\Models\Payment;
use App\Models\Queue;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $branches = Branch::all();
        $services = Service::all();
        $statuses = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'];
        $sources = ['online', 'walk_in', 'phone'];

        foreach ($branches as $branch) {
            $branchStaff = User::where('branch_id', $branch->id)->where('role', 'staff')->get();
            if ($branchStaff->isEmpty()) continue;

            // Generate appointments for the past 30 days and next 7 days
            for ($d = -30; $d <= 7; $d++) {
                $date = now()->addDays($d);
                if ($date->isWeekend()) continue;

                $count = rand(3, 8);
                for ($i = 0; $i < $count; $i++) {
                    $customer = $customers->random();
                    $staff = $branchStaff->random();
                    $selectedServices = $services->random(rand(1, 3));
                    $totalDuration = $selectedServices->sum('duration');
                    $totalAmount = $selectedServices->sum('price');

                    $hour = rand(9, 16);
                    $minute = [0, 15, 30, 45][rand(0, 3)];
                    $startTime = sprintf('%02d:%02d', $hour, $minute);
                    $endTime = Carbon::parse($startTime)->addMinutes($totalDuration)->format('H:i');

                    $status = $d < 0 ? $statuses[rand(0, 4)] : ($d === 0 ? $statuses[rand(0, 2)] : $statuses[rand(0, 1)]);

                    $appointment = Appointment::create([
                        'customer_id' => $customer->id,
                        'staff_id' => $staff->id,
                        'branch_id' => $branch->id,
                        'appointment_date' => $date->toDateString(),
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'status' => $status,
                        'total_amount' => $totalAmount,
                        'source' => $sources[array_rand($sources)],
                    ]);

                    foreach ($selectedServices as $service) {
                        $appointment->services()->attach($service->id, [
                            'price' => $service->price,
                            'duration' => $service->duration,
                        ]);
                    }

                    // Create payments for completed appointments
                    if ($status === 'completed') {
                        $taxAmount = round($totalAmount * 0.10, 2);
                        Payment::create([
                            'appointment_id' => $appointment->id,
                            'customer_id' => $customer->id,
                            'branch_id' => $branch->id,
                            'staff_id' => $staff->id,
                            'amount' => $totalAmount,
                            'tax_amount' => $taxAmount,
                            'discount_amount' => 0,
                            'total_amount' => $totalAmount + $taxAmount,
                            'payment_method' => ['cash', 'card', 'online'][rand(0, 2)],
                            'payment_status' => 'paid',
                            'paid_at' => $date->copy()->setHour($hour + 1),
                        ]);
                    }

                    // Create queue entries for today
                    if ($d === 0 && in_array($status, ['confirmed', 'in_progress'])) {
                        Queue::create([
                            'queue_number' => $i + 1,
                            'appointment_id' => $appointment->id,
                            'customer_id' => $customer->id,
                            'staff_id' => $staff->id,
                            'branch_id' => $branch->id,
                            'status' => $status === 'in_progress' ? 'serving' : 'waiting',
                            'check_in_time' => now()->setHour($hour)->setMinute($minute),
                            'queue_date' => now()->toDateString(),
                        ]);
                    }
                }
            }
        }
    }
}