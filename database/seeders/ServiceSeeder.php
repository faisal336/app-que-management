<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'General Consultation', 'slug' => 'general-consultation', 'duration' => 30, 'price' => 50.00, 'category' => 'Consultation'],
            ['name' => 'Premium Consultation', 'slug' => 'premium-consultation', 'duration' => 60, 'price' => 100.00, 'category' => 'Consultation'],
            ['name' => 'Quick Service', 'slug' => 'quick-service', 'duration' => 15, 'price' => 25.00, 'category' => 'Quick'],
            ['name' => 'Standard Service', 'slug' => 'standard-service', 'duration' => 45, 'price' => 75.00, 'category' => 'Standard'],
            ['name' => 'Full Package', 'slug' => 'full-package', 'duration' => 90, 'price' => 150.00, 'category' => 'Premium'],
            ['name' => 'Express Check-up', 'slug' => 'express-checkup', 'duration' => 20, 'price' => 35.00, 'category' => 'Quick'],
            ['name' => 'Teleconsultation', 'slug' => 'teleconsultation', 'duration' => 30, 'price' => 40.00, 'category' => 'Online'],
            ['name' => 'Follow-up Visit', 'slug' => 'follow-up-visit', 'duration' => 15, 'price' => 20.00, 'category' => 'Follow-up'],
        ];

        $branchIds = Branch::pluck('id')->toArray();

        foreach ($services as $data) {
            $service = Service::firstOrCreate(['slug' => $data['slug']], $data);
            $service->branches()->sync($branchIds);
        }
    }
}