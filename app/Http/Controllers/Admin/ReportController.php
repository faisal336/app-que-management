<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\Branch;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index(Request $request)
    {
        $branches = Branch::active()->get();
        $branchId = $request->branch_id;

        $stats = $this->reportService->getDashboardStats($branchId);
        $revenueChart = $this->reportService->getRevenueChart($branchId, 12);
        $appointmentsByStatus = $this->reportService->getAppointmentsByStatus($branchId);
        $topServices = $this->reportService->getTopServices($branchId, 10);

        return view('admin.reports.index', compact('branches', 'stats', 'revenueChart', 'appointmentsByStatus', 'topServices'));
    }
}