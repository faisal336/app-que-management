<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Downtown Main',
                'slug' => 'downtown-main',
                'address' => '123 Main Street',
                'city' => 'New York',
                'state' => 'NY',
                'zip_code' => '10001',
                'phone' => '(212) 555-0100',
                'email' => 'downtown@queuepro.com',
                'opening_time' => '08:00',
                'closing_time' => '20:00',
                'timezone' => 'America/New_York',
            ],
            [
                'name' => 'Midtown Express',
                'slug' => 'midtown-express',
                'address' => '456 5th Avenue',
                'city' => 'New York',
                'state' => 'NY',
                'zip_code' => '10018',
                'phone' => '(212) 555-0200',
                'email' => 'midtown@queuepro.com',
                'opening_time' => '09:00',
                'closing_time' => '19:00',
                'timezone' => 'America/New_York',
            ],
            [
                'name' => 'Brooklyn Heights',
                'slug' => 'brooklyn-heights',
                'address' => '789 Atlantic Ave',
                'city' => 'Brooklyn',
                'state' => 'NY',
                'zip_code' => '11217',
                'phone' => '(718) 555-0300',
                'email' => 'brooklyn@queuepro.com',
                'opening_time' => '09:00',
                'closing_time' => '18:00',
                'timezone' => 'America/New_York',
            ],
        ];

        foreach ($branches as $data) {
            Branch::firstOrCreate(['slug' => $data['slug']], $data);
        }
    }
}