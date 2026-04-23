<?php
/**
 * Routes, Seeders, Factories, and Config Generator
 * Run: php stubs/generate_routes_seeders.php
 */

$basePath = dirname(__DIR__);

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($path, $content);
    echo "  Created: " . str_replace(dirname(__DIR__) . '/', '', $path) . "\n";
}

echo "\n=== Generating Routes, Seeders & Config ===\n\n";

// ═══════════════════════════════════════
// ROUTES
// ═══════════════════════════════════════

createFile($basePath . '/routes/web.php', <<<'PHP'
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerAppointmentController;
use App\Http\Controllers\Customer\CustomerProfileController;

// ─── Public ───
Route::get('/', fn() => redirect()->route('login'));

// ─── Auth ───
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});
Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Queue Public Display ───
Route::get('queue/display/{branch}', [QueueController::class, 'display'])->name('queue.display');

// ─── Admin / Staff / Receptionist Routes ───
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Branches (super_admin only for CUD)
    Route::resource('branches', BranchController::class);

    // Services
    Route::resource('services', ServiceController::class)->except('show');

    // Staff
    Route::resource('staff', StaffController::class);

    // Customers
    Route::resource('customers', CustomerController::class);

    // Appointments
    Route::resource('appointments', AppointmentController::class);
    Route::get('appointments/{appointment}/status/{status}', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::get('api/available-slots', [AppointmentController::class, 'getAvailableSlots'])->name('api.available-slots');

    // Queue
    Route::get('queue', [QueueController::class, 'index'])->name('queue.index');
    Route::post('queue/walk-in', [QueueController::class, 'addWalkIn'])->name('queue.walk-in');
    Route::post('queue/{queue}/{action}', [QueueController::class, 'action'])->name('queue.action');
    Route::post('queue/call-next', [QueueController::class, 'callNext'])->name('queue.call-next');

    // Payments
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('payments/{payment}/invoice', [PaymentController::class, 'invoice'])->name('payments.invoice');
    Route::get('payments/{payment}/download', [PaymentController::class, 'downloadInvoice'])->name('payments.download');
    Route::post('payments/{payment}/refund', [PaymentController::class, 'refund'])->name('payments.refund');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
});

// ─── Customer Portal Routes ───
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('appointments', [CustomerAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [CustomerAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [CustomerAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('appointments/{appointment}', [CustomerAppointmentController::class, 'show'])->name('appointments.show');
    Route::post('appointments/{appointment}/cancel', [CustomerAppointmentController::class, 'cancel'])->name('appointments.cancel');

    Route::get('staff-by-branch/{branchId}', [CustomerAppointmentController::class, 'getStaffByBranch']);
    Route::get('services-by-branch/{branchId}', [CustomerAppointmentController::class, 'getServicesByBranch']);

    Route::get('profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [CustomerProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/password', [CustomerProfileController::class, 'changePassword'])->name('profile.password');
});
PHP);

// ─── Console Routes (Scheduler) ───
createFile($basePath . '/routes/console.php', <<<'PHP'
<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('reminders:send')->everyFiveMinutes();
Schedule::command('queue:reset-daily')->dailyAt('00:05');
Schedule::command('slots:generate --days=7')->dailyAt('01:00');
PHP);

// ═══════════════════════════════════════
// SEEDERS
// ═══════════════════════════════════════

createFile($basePath . '/database/seeders/DatabaseSeeder.php', <<<'PHP'
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            BranchSeeder::class,
            ServiceSeeder::class,
            UserSeeder::class,
            CustomerSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
PHP);

createFile($basePath . '/database/seeders/RolePermissionSeeder.php', <<<'PHP'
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
PHP);

createFile($basePath . '/database/seeders/BranchSeeder.php', <<<'PHP'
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
PHP);

createFile($basePath . '/database/seeders/ServiceSeeder.php', <<<'PHP'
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
PHP);

createFile($basePath . '/database/seeders/UserSeeder.php', <<<'PHP'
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
PHP);

createFile($basePath . '/database/seeders/CustomerSeeder.php', <<<'PHP'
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
PHP);

createFile($basePath . '/database/seeders/AppointmentSeeder.php', <<<'PHP'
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
                            'id' => Str::uuid(),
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
PHP);

// ═══════════════════════════════════════
// BOOTSTRAP CONFIG (register middleware, etc.)
// ═══════════════════════════════════════

createFile($basePath . '/bootstrap/app.php', <<<'PHP'
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'branch.access' => \App\Http\Middleware\BranchAccessMiddleware::class,
            'active.user' => \App\Http\Middleware\ActiveUserMiddleware::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\ActiveUserMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
PHP);

// ═══════════════════════════════════════
// APP SERVICE PROVIDER
// ═══════════════════════════════════════

createFile($basePath . '/app/Providers/AppServiceProvider.php', <<<'PHP'
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Super admin bypass for all gates
        Gate::before(function ($user, $ability) {
            return $user->isSuperAdmin() ? true : null;
        });
    }
}
PHP);

echo "\n✓ Routes, seeders, and config generated!\n\n";
