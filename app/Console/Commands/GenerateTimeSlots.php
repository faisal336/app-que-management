<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\User;
use App\Models\WorkingHour;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateTimeSlots extends Command
{
    protected $signature = 'slots:generate {--days=7 : Number of days ahead to generate}';
    protected $description = 'Generate available time slots for staff based on working hours';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $this->info("Generating time slots for the next {$days} days...");

        $slotDuration = 30; // minutes
        $created = 0;

        $branches = Branch::active()->get();

        foreach ($branches as $branch) {
            $staffMembers = User::where('branch_id', $branch->id)->staff()->active()->get();

            foreach ($staffMembers as $staff) {
                for ($d = 0; $d < $days; $d++) {
                    $date = now()->addDays($d);
                    $dayOfWeek = $date->dayOfWeek;

                    $workingHour = WorkingHour::where('branch_id', $branch->id)
                        ->where(function ($q) use ($staff) {
                            $q->where('user_id', $staff->id)->orWhereNull('user_id');
                        })
                        ->where('day_of_week', $dayOfWeek)
                        ->where('is_off', false)
                        ->orderByRaw('user_id IS NULL')
                        ->first();

                    if (!$workingHour) continue;

                    $start = Carbon::parse($date->format('Y-m-d') . ' ' . $workingHour->open_time);
                    $end = Carbon::parse($date->format('Y-m-d') . ' ' . $workingHour->close_time);

                    while ($start->copy()->addMinutes($slotDuration)->lte($end)) {
                        $slotEnd = $start->copy()->addMinutes($slotDuration);

                        $exists = TimeSlot::where('branch_id', $branch->id)
                            ->where('user_id', $staff->id)
                            ->where('slot_date', $date->toDateString())
                            ->where('start_time', $start->format('H:i:s'))
                            ->exists();

                        if (!$exists) {
                            TimeSlot::create([
                                'branch_id' => $branch->id,
                                'user_id' => $staff->id,
                                'slot_date' => $date->toDateString(),
                                'start_time' => $start->format('H:i:s'),
                                'end_time' => $slotEnd->format('H:i:s'),
                                'is_available' => true,
                                'is_booked' => false,
                            ]);
                            $created++;
                        }

                        $start->addMinutes($slotDuration);
                    }
                }
            }
        }

        $this->info("Done! {$created} time slots created.");
        return self::SUCCESS;
    }
}