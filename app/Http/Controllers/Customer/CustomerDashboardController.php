<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Appointment;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $customer = Customer::where('user_id', $user->id)->first();

        if (!$customer) {
            return redirect()->route('customer.profile.edit')
                ->with('info', 'Please complete your profile first.');
        }

        $upcomingAppointments = Appointment::where('customer_id', $customer->id)
            ->upcoming()
            ->with(['branch', 'staff', 'services'])
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        $recentAppointments = Appointment::where('customer_id', $customer->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['branch', 'staff', 'services'])
            ->latest('appointment_date')
            ->limit(5)
            ->get();

        $totalAppointments = Appointment::where('customer_id', $customer->id)->count();
        $totalSpent = $customer->payments()->where('payment_status', 'paid')->sum('total_amount');

        return view('customer.dashboard', compact(
            'customer', 'upcomingAppointments', 'recentAppointments',
            'totalAppointments', 'totalSpent'
        ));
    }
}