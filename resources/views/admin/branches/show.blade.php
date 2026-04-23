@extends('layouts.app')
@section('title', $branch->name)
@section('page-title', $branch->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center p-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;background:linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);color:white;">
                    <i class="bi bi-building"></i>
                </div>
                <h5 class="mb-1">{{ $branch->name }}</h5>
                <span class="badge bg-{{ $branch->is_active ? 'success' : 'danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span>
                <hr>
                <div class="text-start">
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-geo-alt text-muted me-2" style="width:20px;"></i><span class="small">{{ $branch->address ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-telephone text-muted me-2" style="width:20px;"></i><span class="small">{{ $branch->phone ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-envelope text-muted me-2" style="width:20px;"></i><span class="small">{{ $branch->email ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center"><i class="bi bi-clock text-muted me-2" style="width:20px;"></i><span class="small">{{ \Carbon\Carbon::parse($branch->opening_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($branch->closing_time)->format('h:i A') }}</span></div>
                </div>
                <div class="mt-3"><a href="{{ route('admin.branches.edit', $branch) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit Branch</a></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="card"><div class="card-body text-center py-3"><div class="fs-3 fw-bold text-primary">{{ $branch->appointments_count }}</div><div class="text-muted small">Appointments</div></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body text-center py-3"><div class="fs-3 fw-bold text-success">{{ $branch->customers_count }}</div><div class="text-muted small">Customers</div></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body text-center py-3"><div class="fs-3 fw-bold text-info">{{ $branch->payments_count }}</div><div class="text-muted small">Payments</div></div></div></div>
        </div>
        <div class="card">
            <div class="card-header"><h6>Staff Members</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Name</th><th>Role</th><th>Email</th></tr></thead>
                        <tbody>
                            @forelse($branch->staff as $member)
                            <tr><td class="fw-medium">{{ $member->name }}</td><td><span class="badge bg-primary">{{ ucfirst($member->role) }}</span></td><td class="text-muted">{{ $member->email }}</td></tr>
                            @empty
                            <tr><td colspan="3"><div class="empty-state py-4"><i class="bi bi-person-badge"></i><p>No staff assigned.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection