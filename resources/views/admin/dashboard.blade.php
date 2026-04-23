@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-calendar-event"></i></div>
                <div>
                    <div class="text-muted small" style="font-size:.75rem;">Today's Appointments</div>
                    <div class="fs-4 fw-bold">{{ $stats['today_appointments'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="text-muted small" style="font-size:.75rem;">Pending</div>
                    <div class="fs-4 fw-bold">{{ $stats['pending_appointments'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="text-muted small" style="font-size:.75rem;">Monthly Revenue</div>
                    <div class="fs-4 fw-bold">${{ number_format($stats['monthly_revenue'], 0) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="bi bi-people"></i></div>
                <div>
                    <div class="text-muted small" style="font-size:.75rem;">Total Customers</div>
                    <div class="fs-4 fw-bold">{{ $stats['total_customers'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Queue Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card" style="border-left: 3px solid #f59e0b;">
            <div class="card-body text-center py-3">
                <div class="text-muted small" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;">Queue Waiting</div>
                <div class="fs-3 fw-bold text-warning">{{ $stats['queue_waiting'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card" style="border-left: 3px solid #4361ee;">
            <div class="card-body text-center py-3">
                <div class="text-muted small" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;">Now Serving</div>
                <div class="fs-3 fw-bold text-primary">{{ $stats['queue_serving'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card" style="border-left: 3px solid #10b981;">
            <div class="card-body text-center py-3">
                <div class="text-muted small" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;">Today's Revenue</div>
                <div class="fs-3 fw-bold text-success">${{ number_format($stats['today_revenue'], 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card" style="border-left: 3px solid #06b6d4;">
            <div class="card-body text-center py-3">
                <div class="text-muted small" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;">New Customers</div>
                <div class="fs-3 fw-bold text-info">{{ $stats['new_customers_this_month'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Revenue Overview</h6>
                <span class="badge bg-primary bg-opacity-10 text-primary">Last 6 months</span>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><h6>Appointments by Status</h6></div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusChart" height="260"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Tables -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Top Services</h6>
                <a href="{{ route('admin.services.index') }}" class="text-decoration-none small">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Service</th><th class="text-center">Bookings</th><th class="text-end">Revenue</th></tr></thead>
                        <tbody>
                            @forelse($topServices as $service)
                            <tr>
                                <td class="fw-medium">{{ $service->name }}</td>
                                <td class="text-center"><span class="badge bg-primary bg-opacity-10 text-primary">{{ $service->bookings }}</span></td>
                                <td class="text-end fw-medium">${{ number_format($service->revenue, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3"><div class="empty-state py-4"><i class="bi bi-grid"></i><p>No data available.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Branches</h6>
                <a href="{{ route('admin.branches.index') }}" class="text-decoration-none small">Manage <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Branch</th><th>City</th><th class="text-center">Status</th></tr></thead>
                        <tbody>
                            @forelse($branches as $branch)
                            <tr>
                                <td class="fw-medium">{{ $branch->name }}</td>
                                <td>{{ $branch->city ?? 'N/A' }}</td>
                                <td class="text-center"><span class="badge bg-{{ $branch->is_active ? 'success' : 'danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3"><div class="empty-state py-4"><i class="bi bi-building"></i><p>No branches.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const revenueData = @json($revenueChart);
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenueData.map(d => d.month),
            datasets: [{
                label: 'Revenue ($)',
                data: revenueData.map(d => d.revenue),
                backgroundColor: 'rgba(67, 97, 238, 0.75)',
                borderColor: '#4361ee',
                borderWidth: 0,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { callback: v => '$' + v.toLocaleString(), font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });

    const statusData = @json($appointmentsByStatus);
    const statusColors = { pending:'#f59e0b', confirmed:'#06b6d4', in_progress:'#4361ee', completed:'#10b981', cancelled:'#ef4444', no_show:'#6b7280' };
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map(s => s.charAt(0).toUpperCase() + s.slice(1).replace('_', ' ')),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: Object.keys(statusData).map(s => statusColors[s] || '#d1d5db'),
                borderWidth: 0,
                spacing: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { padding: 15, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } } } }
        }
    });
</script>
@endpush