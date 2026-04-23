@extends('layouts.app')
@section('title', 'Appointment ' . $appointment->appointment_number)
@section('page-title', 'Appointment Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>{{ $appointment->appointment_number }}</h6>
                <span class="badge bg-{{ $appointment->status_badge }} fs-6 px-3 py-2">{{ ucfirst(str_replace('_',' ',$appointment->status)) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Customer</div><div class="fw-medium"><i class="bi bi-person me-1 text-primary"></i>{{ $appointment->customer?->name }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Staff</div><div class="fw-medium"><i class="bi bi-person-badge me-1 text-primary"></i>{{ $appointment->staff?->name ?? 'Unassigned' }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Branch</div><div class="fw-medium"><i class="bi bi-building me-1 text-primary"></i>{{ $appointment->branch?->name }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Date & Time</div><div class="fw-medium"><i class="bi bi-calendar3 me-1 text-primary"></i>{{ $appointment->appointment_date->format('M d, Y') }} at {{ $appointment->start_time }} - {{ $appointment->end_time }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Source</div><div class="fw-medium"><i class="bi bi-tag me-1 text-primary"></i>{{ ucfirst(str_replace('_',' ',$appointment->source)) }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Total Amount</div><div class="fw-bold fs-5 text-success">${{ number_format($appointment->total_amount, 2) }}</div></div>
                </div>
                @if($appointment->notes)
                    <hr><div class="text-muted small text-uppercase mb-1">Notes</div><p class="mb-0">{{ $appointment->notes }}</p>
                @endif
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h6>Services</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Service</th><th>Duration</th><th class="text-end">Price</th></tr></thead>
                        <tbody>
                            @foreach($appointment->services as $service)
                            <tr><td class="fw-medium">{{ $service->name }}</td><td>{{ $service->pivot->duration }} min</td><td class="text-end">${{ number_format($service->pivot->price, 2) }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr class="bg-light"><td colspan="2" class="fw-bold">Total</td><td class="text-end fw-bold text-success">${{ number_format($appointment->total_amount, 2) }}</td></tr></tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><h6>Actions</h6></div>
            <div class="card-body d-grid gap-2">
                @if($appointment->status === 'pending')
                    <a href="{{ route('admin.appointments.status', [$appointment, 'confirmed']) }}" class="btn btn-info"><i class="bi bi-check-circle me-1"></i>Confirm</a>
                    <a href="{{ route('admin.appointments.status', [$appointment, 'cancelled']) }}" class="btn btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Cancel</a>
                @elseif($appointment->status === 'confirmed')
                    <a href="{{ route('admin.appointments.status', [$appointment, 'in_progress']) }}" class="btn btn-primary"><i class="bi bi-play me-1"></i>Start Service</a>
                    <a href="{{ route('admin.appointments.status', [$appointment, 'no_show']) }}" class="btn btn-outline-secondary"><i class="bi bi-person-x me-1"></i>No Show</a>
                @elseif($appointment->status === 'in_progress')
                    <a href="{{ route('admin.appointments.status', [$appointment, 'completed']) }}" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Complete</a>
                @endif
                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
                @if($appointment->status === 'completed' && !$appointment->payment)
                    <hr>
                    <form method="POST" action="{{ route('admin.payments.store') }}">
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="mb-2"><select name="payment_method" class="form-select form-select-sm"><option value="cash">Cash</option><option value="card">Card</option><option value="online">Online</option></select></div>
                        <button class="btn btn-success w-100"><i class="bi bi-credit-card me-1"></i>Process Payment</button>
                    </form>
                @endif
            </div>
        </div>
        @if($appointment->payment)
        <div class="card mb-3">
            <div class="card-header"><h6>Payment</h6></div>
            <div class="card-body">
                <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Invoice</span><span class="fw-medium">{{ $appointment->payment->invoice_number }}</span></div>
                <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Amount</span><span class="fw-bold">${{ number_format($appointment->payment->total_amount, 2) }}</span></div>
                <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Method</span><span class="fw-medium">{{ ucfirst($appointment->payment->payment_method) }}</span></div>
                <div class="d-flex justify-content-between small"><span class="text-muted">Status</span><span class="badge bg-{{ $appointment->payment->status_badge }}">{{ ucfirst($appointment->payment->payment_status) }}</span></div>
            </div>
        </div>
        @endif
        @if($appointment->queue)
        <div class="card text-center" style="background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%); color: white;">
            <div class="card-body py-4">
                <div class="small text-white-50 text-uppercase mb-1">Queue Number</div>
                <div class="display-3 fw-bold">#{{ $appointment->queue->queue_number }}</div>
                <span class="badge bg-white text-dark mt-2">{{ ucfirst($appointment->queue->status) }}</span>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection