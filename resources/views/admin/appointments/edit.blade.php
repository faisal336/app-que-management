@extends('layouts.app')
@section('title', 'Edit Appointment')
@section('page-title', 'Edit Appointment #' . $appointment->appointment_number)

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Customer *</label>
                    <select name="customer_id" class="form-select select2" required>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ $appointment->customer_id == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Branch *</label>
                    <select name="branch_id" class="form-select" required>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ $appointment->branch_id == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Staff</label>
                    <select name="staff_id" class="form-select">
                        <option value="">Auto-assign</option>
                        @foreach($staff as $member)
                            <option value="{{ $member->id }}" {{ $appointment->staff_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date *</label>
                    <input type="date" name="appointment_date" class="form-control" value="{{ $appointment->appointment_date->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time *</label>
                    <input type="time" name="start_time" class="form-control" value="{{ $appointment->start_time }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Services *</label>
                    <select name="services[]" class="form-select select2" multiple required>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $appointment->services->contains($service->id) ? 'selected' : '' }}>{{ $service->name }} ({{ $service->formatted_price }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ $appointment->notes }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Appointment</button>
                <a href="{{ route('admin.appointments.show', $appointment) }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')<script>$('.select2').select2({ theme: 'bootstrap-5' });</script>@endpush