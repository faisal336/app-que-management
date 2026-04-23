@extends('layouts.app')
@section('title', $staff->name)
@section('page-title', 'Staff Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body p-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;font-weight:700;background:linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);color:white;">
                    {{ strtoupper(substr($staff->name, 0, 2)) }}
                </div>
                <h5 class="mb-1">{{ $staff->name }}</h5>
                <div class="mb-2">
                    <span class="badge bg-primary">{{ ucfirst($staff->role) }}</span>
                    <span class="badge bg-{{ $staff->is_active ? 'success' : 'danger' }}">{{ $staff->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <hr>
                <div class="text-start">
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-envelope text-muted me-2" style="width:20px;"></i><span class="small">{{ $staff->email }}</span></div>
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-telephone text-muted me-2" style="width:20px;"></i><span class="small">{{ $staff->phone ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-building text-muted me-2" style="width:20px;"></i><span class="small">{{ $staff->branch?->name ?? 'N/A' }}</span></div>
                    @if($staff->staffProfile)
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-star text-muted me-2" style="width:20px;"></i><span class="small">{{ $staff->staffProfile->specialization ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center"><i class="bi bi-briefcase text-muted me-2" style="width:20px;"></i><span class="small">{{ $staff->staffProfile->experience_years }} years experience</span></div>
                    @endif
                </div>
                <div class="mt-3"><a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit Profile</a></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6>Services Offered</h6></div>
            <div class="card-body">
                @forelse($staff->staffServices as $service)
                    <span class="badge bg-info bg-opacity-10 text-info me-1 mb-1 px-3 py-2">{{ $service->name }}</span>
                @empty
                    <span class="text-muted">No services assigned</span>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h6>Recent Appointments</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Date & Time</th><th>Customer</th><th class="text-center">Status</th></tr></thead>
                        <tbody>
                            @forelse($staff->appointments as $apt)
                            <tr>
                                <td><div class="fw-medium">{{ $apt->appointment_date->format('M d, Y') }}</div><small class="text-muted">{{ $apt->start_time }}</small></td>
                                <td>{{ $apt->customer?->name }}</td>
                                <td class="text-center"><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3"><div class="empty-state py-4"><i class="bi bi-calendar-x"></i><p>No appointments yet.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection