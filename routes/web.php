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