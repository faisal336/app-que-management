<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Models\WorkingHour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $services = Service::all();

        // Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@queuepro.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );
        $admin->assignRole('super_admin');

        // Staff members for each branch
        $staffData = [
            ['name' => 'Dr. Sarah Johnson', 'email' => 'sarah@queuepro.com', 'specialization' => 'General Practice', 'experience' => 8],
            ['name' => 'Dr. Michael Chen', 'email' => 'michael@queuepro.com', 'specialization' => 'Premium Services', 'experience' => 12],
            ['name' => 'Lisa Rodriguez', 'email' => 'lisa@queuepro.com', 'specialization' => 'Quick Services', 'experience' => 5],
            ['name' => 'James Wilson', 'email' => 'james@queuepro.com', 'specialization' => 'Consultations', 'experience' => 6],
            ['name' => 'Emily Davis', 'email' => 'emily@queuepro.com', 'specialization' => 'Online Services', 'experience' => 3],
            ['name' => 'Robert Taylor', 'email' => 'robert@queuepro.com', 'specialization' => 'Full Package', 'experience' => 10],
        ];

        foreach ($staffData as $i => $data) {
            $branch = $branches[$i % $branches->count()];

            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'staff',
                    'branch_id' => $branch->id,
                    'phone' => '(555) ' . rand(100, 999) . '-' . rand(1000, 9999),
                    'is_active' => true,
                ]
            );
            $user->assignRole('staff');

            StaffProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialization' => $data['specialization'],
                    'bio' => "Experienced professional with {$data['experience']} years in {$data['specialization']}.",
                    'experience_years' => $data['experience'],
                    'max_daily_appointments' => 20,
                    'rating' => round(rand(35, 50) / 10, 1),
                ]
            );

            // Assign random services
            $user->staffServices()->syncWithoutDetaching(
                $services->random(rand(3, 6))->pluck('id')->toArray()
            );

            // Working hours (Mon-Fri)
            for ($day = 1; $day <= 5; $day++) {
                WorkingHour::firstOrCreate([
                    'branch_id' => $branch->id,
                    'user_id' => $user->id,
                    'day_of_week' => $day,
                ], [
                    'open_time' => '09:00',
                    'close_time' => '17:00',
                    'is_off' => false,
                ]);
            }
            // Saturday half-day
            WorkingHour::firstOrCreate([
                'branch_id' => $branch->id,
                'user_id' => $user->id,
                'day_of_week' => 6,
            ], [
                'open_time' => '09:00',
                'close_time' => '13:00',
                'is_off' => false,
            ]);
        }

        // Receptionists
        foreach ($branches as $branch) {
            $recep = User::firstOrCreate(
                ['email' => 'reception-' . $branch->slug . '@queuepro.com'],
                [
                    'name' => 'Reception ' . $branch->name,
                    'password' => Hash::make('password'),
                    'role' => 'receptionist',
                    'branch_id' => $branch->id,
                    'is_active' => true,
                ]
            );
            $recep->assignRole('receptionist');
        }

        // Demo customer user
        $custUser = User::firstOrCreate(
            ['email' => 'customer@queuepro.com'],
            [
                'name' => 'John Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '(555) 123-4567',
                'is_active' => true,
            ]
        );
        $custUser->assignRole('customer');
    }
}