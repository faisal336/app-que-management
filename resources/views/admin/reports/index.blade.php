@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)<option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filter</button></div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-primary">{{ $stats['today_appointments'] }}</div><div class="text-muted small">Today Appointments</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-success">${{ number_format($stats['monthly_revenue'], 2) }}</div><div class="text-muted small">Monthly Revenue</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-info">{{ $stats['total_customers'] }}</div><div class="text-muted small">Total Customers</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-warning">{{ $stats['new_customers_this_month'] }}</div><div class="text-muted small">New Customers (Month)</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card"><div class="card-header"><h6 class="mb-0">Revenue (12 Months)</h6></div><div class="card-body"><canvas id="revenueChart" height="300"></canvas></div></div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-header"><h6 class="mb-0">Appointments by Status</h6></div><div class="card-body"><canvas id="statusChart" height="250"></canvas></div></div>
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Top Services</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Service</th><th>Bookings</th><th class="text-end">Revenue</th></tr></thead>
                    <tbody>
                        @foreach($topServices as $s)
                        <tr><td>{{ $s->name }}</td><td>{{ $s->bookings }}</td><td class="text-end">${{ number_format($s->revenue, 2) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const rd = @json($revenueChart);
new Chart(document.getElementById('revenueChart'), {
    type: 'line', data: { labels: rd.map(d=>d.month), datasets: [{ label:'Revenue ($)', data: rd.map(d=>d.revenue), borderColor:'#4361ee', backgroundColor:'rgba(67,97,238,0.1)', fill:true, tension:0.3 }] },
    options: { responsive:true, scales: { y: { beginAtZero:true, ticks:{callback:v=>'$'+v.toLocaleString()} } } }
});
const sd = @json($appointmentsByStatus);
const sc = {pending:'#ffc107',confirmed:'#0dcaf0',in_progress:'#4361ee',completed:'#198754',cancelled:'#dc3545',no_show:'#6c757d'};
new Chart(document.getElementById('statusChart'), {
    type:'doughnut', data: { labels:Object.keys(sd).map(s=>s.replace('_',' ')), datasets:[{data:Object.values(sd),backgroundColor:Object.keys(sd).map(s=>sc[s]||'#adb5bd')}] },
    options: { responsive:true, plugins:{legend:{position:'bottom'}} }
});
</script>
@endpush