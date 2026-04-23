@extends('layouts.customer')
@section('title', 'My Dashboard')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4>Welcome back, {{ $customer->name }}!</h4>
        <p class="text-muted mb-0">Here's a summary of your account activity.</p>
    </div>
    <a href="{{ route('customer.appointments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Book Appointment
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="stat-card">
                <div class="stat-value text-primary">{{ $totalAppointments }}</div>
                <div class="stat-label">Total Appointments</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="stat-card">
                <div class="stat-value text-success">${{ number_format($totalSpent, 2) }}</div>
                <div class="stat-label">Total Spent</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="stat-card">
                <div class="stat-value text-warning">{{ $customer->loyalty_points }}</div>
                <div class="stat-label">Loyalty Points</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="stat-card">
                <div class="stat-value text-info">{{ $upcomingAppointments->count() }}</div>
                <div class="stat-label">Upcoming</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>Upcoming Appointments</h6>
                <a href="{{ route('customer.appointments.index') }}" class="text-decoration-none small">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="card-body p-0">
                @if($upcomingAppointments->count())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Date & Time</th><th>Branch</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $apt)
                            <tr>
                                <td>
                                    <a href="{{ route('customer.appointments.show', $apt) }}" class="text-decoration-none fw-medium">
                                        {{ $apt->appointment_date->format('M d, Y') }}
                                    </a>
                                    <div class="text-muted small">{{ $apt->start_time }}</div>
                                </td>
                                <td>{{ $apt->branch?->name }}</td>
                                <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p class="mb-1">No upcoming appointments</p>
                    <a href="{{ route('customer.appointments.create') }}" class="btn btn-sm btn-outline-primary mt-2">Book Now</a>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h6>Recent History</h6>
            </div>
            <div class="card-body p-0">
                @if($recentAppointments->count())
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Date</th><th>Amount</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentAppointments as $apt)
                            <tr>
                                <td>{{ $apt->appointment_date->format('M d, Y') }}</td>
                                <td class="fw-medium">${{ number_format($apt->total_amount, 2) }}</td>
                                <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-clock-history"></i>
                    <p>No recent appointments</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection