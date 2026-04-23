<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getDashboardStats(?string $branchId = null): array
    {
        $today = now()->toDateString();
        $thisMonth = now()->startOfMonth()->toDateString();

        $appointmentQuery = Appointment::query();
        $paymentQuery = Payment::query();
        $queueQuery = Queue::query();
        $customerQuery = Customer::query();

        if ($branchId) {
            $appointmentQuery->where('branch_id', $branchId);
            $paymentQuery->where('branch_id', $branchId);
            $queueQuery->where('branch_id', $branchId);
            $customerQuery->where('branch_id', $branchId);
        }

        return [
            'today_appointments' => (clone $appointmentQuery)->where('appointment_date', $today)->count(),
            'pending_appointments' => (clone $appointmentQuery)->where('status', 'pending')->count(),
            'monthly_revenue' => (clone $paymentQuery)->where('payment_status', 'paid')
                ->where('paid_at', '>=', $thisMonth)->sum('total_amount'),
            'today_revenue' => (clone $paymentQuery)->where('payment_status', 'paid')
                ->whereDate('paid_at', $today)->sum('total_amount'),
            'total_customers' => (clone $customerQuery)->count(),
            'new_customers_this_month' => (clone $customerQuery)->where('created_at', '>=', $thisMonth)->count(),
            'queue_waiting' => (clone $queueQuery)->where('queue_date', $today)->where('status', 'waiting')->count(),
            'queue_serving' => (clone $queueQuery)->where('queue_date', $today)->where('status', 'serving')->count(),
        ];
    }

    public function getRevenueChart(?string $branchId = null, int $months = 6): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $query = Payment::where('payment_status', 'paid')
                ->whereYear('paid_at', $date->year)
                ->whereMonth('paid_at', $date->month);

            if ($branchId) $query->where('branch_id', $branchId);

            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => (float) $query->sum('total_amount'),
            ];
        }
        return $data;
    }

    public function getAppointmentsByStatus(?string $branchId = null): array
    {
        $query = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status');

        if ($branchId) $query->where('branch_id', $branchId);

        return $query->pluck('count', 'status')->toArray();
    }

    public function getTopServices(?string $branchId = null, int $limit = 5): array
    {
        $query = DB::table('appointment_service')
            ->join('services', 'services.id', '=', 'appointment_service.service_id')
            ->join('appointments', 'appointments.id', '=', 'appointment_service.appointment_id')
            ->select('services.name', DB::raw('COUNT(*) as bookings'), DB::raw('SUM(appointment_service.price) as revenue'))
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('bookings')
            ->limit($limit);

        if ($branchId) $query->where('appointments.branch_id', $branchId);

        return $query->get()->toArray();
    }
}