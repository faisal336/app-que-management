@extends('layouts.customer')
@section('title', 'Appointment Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="{{ route('customer.appointments.index') }}" class="text-decoration-none">Appointments</a></li>
                <li class="breadcrumb-item active">{{ $appointment->appointment_number }}</li>
            </ol>
        </nav>
        <h4 class="mb-0">Appointment Details</h4>
    </div>
    <span class="badge bg-{{ $appointment->status_badge }} fs-6 px-3 py-2">{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</span>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6>{{ $appointment->appointment_number }}</h6>
            </div>
            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase mb-1">Branch</div>
                        <div class="fw-medium"><i class="bi bi-building me-1 text-primary"></i>{{ $appointment->branch?->name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase mb-1">Staff</div>
                        <div class="fw-medium"><i class="bi bi-person me-1 text-primary"></i>{{ $appointment->staff?->name ?? 'To be assigned' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase mb-1">Date</div>
                        <div class="fw-medium"><i class="bi bi-calendar3 me-1 text-primary"></i>{{ $appointment->appointment_date->format('l, M d, Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase mb-1">Time</div>
                        <div class="fw-medium"><i class="bi bi-clock me-1 text-primary"></i>{{ $appointment->start_time }} - {{ $appointment->end_time }}</div>
                    </div>
                </div>

                <h6 class="text-uppercase text-muted small mb-3">Services</h6>
                <div class="border rounded-3 overflow-hidden">
                    @foreach($appointment->services as $service)
                    <div class="d-flex justify-content-between align-items-center p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>
                            <div class="fw-medium">{{ $service->name }}</div>
                            <small class="text-muted">{{ $service->pivot->duration }} minutes</small>
                        </div>
                        <div class="fw-bold">${{ number_format($service->pivot->price, 2) }}</div>
                    </div>
                    @endforeach
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light">
                        <div class="fw-bold fs-5">Total</div>
                        <div class="fw-bold fs-5 text-success">${{ number_format($appointment->total_amount, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($appointment->queue)
        <div class="card mb-3 text-center border-0" style="background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); color: white;">
            <div class="card-body py-4">
                <div class="small text-white-50 text-uppercase mb-1">Your Queue Number</div>
                <div class="display-2 fw-bold">#{{ $appointment->queue->queue_number }}</div>
                <span class="badge bg-white text-dark mt-2">{{ ucfirst($appointment->queue->status) }}</span>
            </div>
        </div>
        @endif

        @if(in_array($appointment->status, ['pending', 'confirmed']))
        <div class="card">
            <div class="card-header"><h6>Actions</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.appointments.cancel', $appointment) }}" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                    @csrf
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-x-circle me-1"></i>Cancel Appointment
                    </button>
                </form>
            </div>
        </div>
        @endif

        <div class="card mt-3">
            <div class="card-header"><h6>Need Help?</h6></div>
            <div class="card-body">
                <p class="text-muted small mb-2">For any changes or questions about your appointment, please contact us.</p>
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-telephone me-2"></i>Contact your branch directly
                </div>
            </div>
        </div>
    </div>
</div>
@endsection