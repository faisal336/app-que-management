@extends('layouts.customer')
@section('title', 'Book Appointment')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-calendar-plus me-2 text-primary"></i>Book an Appointment</h4>
    <p class="text-muted mb-0">Fill in the details below to schedule your visit.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('customer.appointments.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Select Branch <span class="text-danger">*</span></label>
                            <select name="branch_id" id="branch_select" class="form-select @error('branch_id') is-invalid @enderror" required>
                                <option value="">Choose a branch...</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }} &mdash; {{ $branch->city }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Preferred Staff <span class="text-muted fw-normal">(optional)</span></label>
                            <select name="staff_id" id="staff_select" class="form-select">
                                <option value="">Any available staff</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Services <span class="text-danger">*</span></label>
                            <select name="services[]" id="service_select" class="form-select select2 @error('services') is-invalid @enderror" multiple required>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" data-duration="{{ $service->duration }}" data-price="{{ $service->price }}">
                                        {{ $service->name }} ({{ $service->formatted_duration }} &mdash; {{ $service->formatted_price }})
                                    </option>
                                @endforeach
                            </select>
                            @error('services')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Select one or more services for your appointment.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Preferred Date <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" min="{{ date('Y-m-d') }}" value="{{ old('appointment_date') }}" required>
                            @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Preferred Time <span class="text-danger">*</span></label>
                            <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time') }}" required>
                            @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Notes <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Any special requests or preferences...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-calendar-check me-2"></i>Confirm Booking
                        </button>
                        <a href="{{ route('customer.appointments.index') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6>Booking Tips</h6></div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3"><i class="bi bi-clock text-primary"></i></div>
                    <div><strong class="small">Book Early</strong><p class="text-muted small mb-0">Book at least 24 hours in advance for best availability.</p></div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3"><i class="bi bi-star text-success"></i></div>
                    <div><strong class="small">Earn Points</strong><p class="text-muted small mb-0">Earn loyalty points with every completed appointment.</p></div>
                </div>
                <div class="d-flex align-items-start">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3"><i class="bi bi-bell text-warning"></i></div>
                    <div><strong class="small">Reminders</strong><p class="text-muted small mb-0">You'll receive a reminder before your appointment.</p></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$('#branch_select').on('change', function() {
    var branchId = $(this).val();
    if (!branchId) return;
    $.get('/customer/staff-by-branch/' + branchId, function(data) {
        var sel = $('#staff_select');
        sel.html('<option value="">Any available staff</option>');
        data.forEach(function(s) { sel.append('<option value="'+s.id+'">'+s.name+'</option>'); });
    });
});
$('#service_select').select2({ theme: 'bootstrap-5', placeholder: 'Select services...' });
</script>
@endpush