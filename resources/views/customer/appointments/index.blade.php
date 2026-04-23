@extends('layouts.customer')
@section('title', 'My Appointments')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4>My Appointments</h4>
        <p class="text-muted mb-0">View and manage all your appointments.</p>
    </div>
    <a href="{{ route('customer.appointments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Book New
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($appointments->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date & Time</th>
                        <th>Branch</th>
                        <th>Services</th>
                        <th class="text-end">Amount</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $apt)
                    <tr>
                        <td>
                            <a href="{{ route('customer.appointments.show', $apt) }}" class="fw-medium text-decoration-none">
                                {{ $apt->appointment_number }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $apt->appointment_date->format('M d, Y') }}</div>
                            <small class="text-muted">{{ $apt->start_time }}</small>
                        </td>
                        <td>{{ $apt->branch?->name }}</td>
                        <td>
                            @foreach($apt->services->take(2) as $service)
                                <span class="badge bg-light text-dark me-1">{{ $service->name }}</span>
                            @endforeach
                            @if($apt->services->count() > 2)
                                <span class="badge bg-light text-muted">+{{ $apt->services->count() - 2 }}</span>
                            @endif
                        </td>
                        <td class="text-end fw-medium">${{ number_format($apt->total_amount, 2) }}</td>
                        <td class="text-center">
                            <span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('customer.appointments.show', $apt) }}" class="btn btn-sm btn-outline-primary me-1" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(in_array($apt->status, ['pending', 'confirmed']))
                                <form method="POST" action="{{ route('customer.appointments.cancel', $apt) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger" title="Cancel">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state py-5">
            <i class="bi bi-calendar-plus" style="font-size:3rem;"></i>
            <h6 class="mt-2 text-dark">No appointments yet</h6>
            <p class="text-muted">Book your first appointment to get started!</p>
            <a href="{{ route('customer.appointments.create') }}" class="btn btn-primary mt-1">
                <i class="bi bi-plus-circle me-1"></i>Book Appointment
            </a>
        </div>
        @endif
    </div>
    @if($appointments->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-center py-3">
        {{ $appointments->links() }}
    </div>
    @endif
</div>
@endsection