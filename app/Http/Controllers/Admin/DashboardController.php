<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\Branch;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index()
    {
        $user = auth()->user();
        $branchId = $user->isSuperAdmin() ? null : $user->branch_id;

        $stats = $this->reportService->getDashboardStats($branchId);
        $revenueChart = $this->reportService->getRevenueChart($branchId);
        $appointmentsByStatus = $this->reportService->getAppointmentsByStatus($branchId);
        $topServices = $this->reportService->getTopServices($branchId);
        $branches = Branch::active()->get();

        return view('admin.dashboard', compact(
            'stats', 'revenueChart', 'appointmentsByStatus', 'topServices', 'branches'
        ));
    }
}