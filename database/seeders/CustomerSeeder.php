<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();
        $customerUser = User::where('email', 'customer@queuepro.com')->first();

        // Link demo customer user
        if ($customerUser) {
            Customer::firstOrCreate(
                ['user_id' => $customerUser->id],
                [
                    'name' => $customerUser->name,
                    'phone' => $customerUser->phone,
                    'email' => $customerUser->email,
                    'branch_id' => $branches->first()->id,
                    'is_loyalty_member' => true,
                    'loyalty_points' => 250,
                ]
            );
        }

        $customers = [
            ['name' => 'Alice Thompson', 'phone' => '(555) 201-0001', 'email' => 'alice.t@example.com', 'gender' => 'female', 'loyalty' => true, 'points' => 150],
            ['name' => 'Bob Martinez', 'phone' => '(555) 201-0002', 'email' => 'bob.m@example.com', 'gender' => 'male', 'loyalty' => true, 'points' => 320],
            ['name' => 'Carol White', 'phone' => '(555) 201-0003', 'email' => 'carol.w@example.com', 'gender' => 'female', 'loyalty' => false, 'points' => 0],
            ['name' => 'David Kim', 'phone' => '(555) 201-0004', 'email' => 'david.k@example.com', 'gender' => 'male', 'loyalty' => true, 'points' => 500],
            ['name' => 'Eva Brown', 'phone' => '(555) 201-0005', 'email' => 'eva.b@example.com', 'gender' => 'female', 'loyalty' => false, 'points' => 0],
            ['name' => 'Frank Lee', 'phone' => '(555) 201-0006', 'email' => 'frank.l@example.com', 'gender' => 'male', 'loyalty' => true, 'points' => 75],
            ['name' => 'Grace Park', 'phone' => '(555) 201-0007', 'email' => 'grace.p@example.com', 'gender' => 'female', 'loyalty' => true, 'points' => 890],
            ['name' => 'Henry Adams', 'phone' => '(555) 201-0008', 'email' => 'henry.a@example.com', 'gender' => 'male', 'loyalty' => false, 'points' => 0],
            ['name' => 'Irene Nelson', 'phone' => '(555) 201-0009', 'email' => 'irene.n@example.com', 'gender' => 'female', 'loyalty' => true, 'points' => 210],
            ['name' => 'Jack Cooper', 'phone' => '(555) 201-0010', 'email' => 'jack.c@example.com', 'gender' => 'male', 'loyalty' => false, 'points' => 0],
        ];

        foreach ($customers as $data) {
            Customer::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'gender' => $data['gender'],
                    'branch_id' => $branches->random()->id,
                    'is_loyalty_member' => $data['loyalty'],
                    'loyalty_points' => $data['points'],
                ]
            );
        }
    }
}