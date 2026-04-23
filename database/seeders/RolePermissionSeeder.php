<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage branches', 'view branches',
            'manage services', 'view services',
            'manage staff', 'view staff',
            'manage customers', 'view customers',
            'manage appointments', 'view appointments',
            'manage queue', 'view queue',
            'manage payments', 'view payments',
            'view reports',
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $staff = Role::firstOrCreate(['name' => 'staff']);
        $staff->givePermissionTo(['view appointments', 'manage appointments', 'view queue', 'manage queue', 'view customers']);

        $receptionist = Role::firstOrCreate(['name' => 'receptionist']);
        $receptionist->givePermissionTo(['view appointments', 'manage appointments', 'view queue', 'manage queue', 'view customers', 'manage customers', 'view payments', 'manage payments']);

        $customer = Role::firstOrCreate(['name' => 'customer']);
        $customer->givePermissionTo(['view appointments']);
    }
}