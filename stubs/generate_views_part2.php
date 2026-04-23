<?php
/**
 * Views Generator Part 2: DataTable pages, Queue, Payments, Customer Portal
 * Run: php stubs/generate_views_part2.php
 */

$basePath = dirname(__DIR__);

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($path, $content);
    echo "  Created: " . str_replace(dirname(__DIR__) . '/', '', $path) . "\n";
}

echo "\n=== Generating Views Part 2 ===\n\n";

// ═══════════════════════════════════════
// APPOINTMENTS (DataTable)
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/appointments/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Appointments')
@section('page-title', 'Appointments')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form id="filter-form" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Staff</label>
                <select name="staff_id" class="form-select form-select-sm">
                    <option value="">All Staff</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['pending','confirmed','in_progress','completed','cancelled','no_show'] as $s)
                        <option value="{{ $s }}">{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Appointments</h6>
        <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Appointment</a>
    </div>
    <div class="card-body">
        {{ $dataTable->table(['class' => 'table table-hover table-striped w-100']) }}
    </div>
</div>
@endsection

@push('scripts')
{{ $dataTable->scripts() }}
<script>
$('#filter-form').on('submit', function(e) {
    e.preventDefault();
    window.LaravelDataTables['appointments-table'].ajax.url(
        '{!! route("admin.appointments.index") !!}?' + $(this).serialize()
    ).load();
});
</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/admin/appointments/create.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Create Appointment')
@section('page-title', 'New Appointment')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.appointments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Customer *</label>
                    <select name="customer_id" class="form-select select2 @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} {{ $customer->phone ? "({$customer->phone})" : '' }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Branch *</label>
                    <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                        <option value="">Select Branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Staff</label>
                    <select name="staff_id" id="staff_id" class="form-select">
                        <option value="">Auto-assign</option>
                        @foreach($staff as $member)
                            <option value="{{ $member->id }}" {{ old('staff_id') == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date *</label>
                    <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" value="{{ old('appointment_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                    @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time *</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" value="{{ old('start_time', '09:00') }}" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Services *</label>
                    <select name="services[]" class="form-select select2 @error('services') is-invalid @enderror" multiple required>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ in_array($service->id, old('services', [])) ? 'selected' : '' }}>{{ $service->name }} ({{ $service->formatted_duration }} - {{ $service->formatted_price }})</option>
                        @endforeach
                    </select>
                    @error('services')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Source</label>
                    <select name="source" class="form-select">
                        <option value="walk_in" {{ old('source') == 'walk_in' ? 'selected' : '' }}>Walk-in</option>
                        <option value="phone" {{ old('source') == 'phone' ? 'selected' : '' }}>Phone</option>
                        <option value="online" {{ old('source') == 'online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Appointment</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>$('.select2').select2({ theme: 'bootstrap-5' });</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/admin/appointments/edit.blade.php', <<<'BLADE'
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
BLADE);

createFile($basePath . '/resources/views/admin/appointments/show.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Appointment ' . $appointment->appointment_number)
@section('page-title', 'Appointment Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $appointment->appointment_number }}</h6>
                <span class="badge bg-{{ $appointment->status_badge }} fs-6">{{ ucfirst(str_replace('_',' ',$appointment->status)) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Customer</p>
                        <p class="fw-bold">{{ $appointment->customer?->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Staff</p>
                        <p class="fw-bold">{{ $appointment->staff?->name ?? 'Unassigned' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Branch</p>
                        <p class="fw-bold">{{ $appointment->branch?->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Date & Time</p>
                        <p class="fw-bold">{{ $appointment->appointment_date->format('M d, Y') }} at {{ $appointment->start_time }} - {{ $appointment->end_time }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Source</p>
                        <p class="fw-bold">{{ ucfirst(str_replace('_',' ',$appointment->source)) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 text-muted small">Total Amount</p>
                        <p class="fw-bold fs-5 text-success">${{ number_format($appointment->total_amount, 2) }}</p>
                    </div>
                </div>
                @if($appointment->notes)
                    <hr>
                    <p class="mb-1 text-muted small">Notes</p>
                    <p>{{ $appointment->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Services -->
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Services</h6></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Service</th><th>Duration</th><th class="text-end">Price</th></tr></thead>
                    <tbody>
                        @foreach($appointment->services as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->pivot->duration }} min</td>
                            <td class="text-end">${{ number_format($service->pivot->price, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="fw-bold"><td colspan="2">Total</td><td class="text-end">${{ number_format($appointment->total_amount, 2) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Status Actions -->
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Actions</h6></div>
            <div class="card-body d-grid gap-2">
                @if($appointment->status === 'pending')
                    <a href="{{ route('admin.appointments.status', [$appointment, 'confirmed']) }}" class="btn btn-info"><i class="bi bi-check-circle me-1"></i>Confirm</a>
                    <a href="{{ route('admin.appointments.status', [$appointment, 'cancelled']) }}" class="btn btn-danger"><i class="bi bi-x-circle me-1"></i>Cancel</a>
                @elseif($appointment->status === 'confirmed')
                    <a href="{{ route('admin.appointments.status', [$appointment, 'in_progress']) }}" class="btn btn-primary"><i class="bi bi-play me-1"></i>Start Service</a>
                    <a href="{{ route('admin.appointments.status', [$appointment, 'no_show']) }}" class="btn btn-secondary"><i class="bi bi-person-x me-1"></i>No Show</a>
                @elseif($appointment->status === 'in_progress')
                    <a href="{{ route('admin.appointments.status', [$appointment, 'completed']) }}" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Complete</a>
                @endif
                <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a>

                @if($appointment->status === 'completed' && !$appointment->payment)
                    <hr>
                    <form method="POST" action="{{ route('admin.payments.store') }}">
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="mb-2">
                            <select name="payment_method" class="form-select form-select-sm">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                        <button class="btn btn-success w-100"><i class="bi bi-credit-card me-1"></i>Process Payment</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Payment Info -->
        @if($appointment->payment)
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Payment</h6></div>
            <div class="card-body">
                <p class="mb-1"><span class="text-muted">Invoice:</span> {{ $appointment->payment->invoice_number }}</p>
                <p class="mb-1"><span class="text-muted">Amount:</span> <strong>${{ number_format($appointment->payment->total_amount, 2) }}</strong></p>
                <p class="mb-1"><span class="text-muted">Method:</span> {{ ucfirst($appointment->payment->payment_method) }}</p>
                <p class="mb-0"><span class="text-muted">Status:</span> <span class="badge bg-{{ $appointment->payment->status_badge }}">{{ ucfirst($appointment->payment->payment_status) }}</span></p>
            </div>
        </div>
        @endif

        <!-- Queue Info -->
        @if($appointment->queue)
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Queue</h6></div>
            <div class="card-body text-center">
                <div class="display-4 fw-bold text-primary">#{{ $appointment->queue->queue_number }}</div>
                <span class="badge bg-{{ $appointment->queue->status_badge }}">{{ ucfirst($appointment->queue->status) }}</span>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
BLADE);

// ═══════════════════════════════════════
// STAFF (DataTable)
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/staff/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Staff')
@section('page-title', 'Staff Management')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form id="filter-form" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="staff">Staff</option>
                    <option value="receptionist">Receptionist</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Staff Members</h6>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Staff</a>
    </div>
    <div class="card-body">{{ $dataTable->table(['class' => 'table table-hover table-striped w-100']) }}</div>
</div>
@endsection

@push('scripts')
{{ $dataTable->scripts() }}
<script>
$('#filter-form').on('submit', function(e) {
    e.preventDefault();
    window.LaravelDataTables['staff-table'].ajax.url('{!! route("admin.staff.index") !!}?' + $(this).serialize()).load();
});
</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/admin/staff/create.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Add Staff')
@section('page-title', 'Add Staff Member')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.staff.store') }}">
            @csrf
            @include('admin.staff._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Staff</button>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')<script>$('.select2').select2({ theme: 'bootstrap-5' });</script>@endpush
BLADE);

createFile($basePath . '/resources/views/admin/staff/edit.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Edit Staff')
@section('page-title', 'Edit Staff Member')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.staff.update', $staff) }}">
            @csrf @method('PUT')
            @include('admin.staff._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Staff</button>
                <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')<script>$('.select2').select2({ theme: 'bootstrap-5' });</script>@endpush
BLADE);

createFile($basePath . '/resources/views/admin/staff/_form.blade.php', <<<'BLADE'
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $staff->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $staff->email ?? '') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $staff->phone ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Role *</label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="staff" {{ old('role', $staff->role ?? '') == 'staff' ? 'selected' : '' }}>Staff</option>
            <option value="receptionist" {{ old('role', $staff->role ?? '') == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Branch *</label>
        <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
            <option value="">Select Branch</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ old('branch_id', $staff->branch_id ?? '') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Password {{ isset($staff) ? '(leave blank to keep)' : '*' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ isset($staff) ? '' : 'required' }}>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="col-12"><hr><h6>Profile Details</h6></div>
    <div class="col-md-4">
        <label class="form-label">Specialization</label>
        <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $staff->staffProfile->specialization ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Experience (years)</label>
        <input type="number" name="experience_years" class="form-control" min="0" max="50" value="{{ old('experience_years', $staff->staffProfile->experience_years ?? 0) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Max Daily Appointments</label>
        <input type="number" name="max_daily_appointments" class="form-control" min="1" max="100" value="{{ old('max_daily_appointments', $staff->staffProfile->max_daily_appointments ?? 20) }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="2">{{ old('bio', $staff->staffProfile->bio ?? '') }}</textarea>
    </div>
    <div class="col-md-12">
        <label class="form-label">Services</label>
        <select name="services[]" class="form-select select2" multiple>
            @foreach($services as $service)
                <option value="{{ $service->id }}" {{ in_array($service->id, old('services', isset($staff) ? $staff->staffServices->pluck('id')->toArray() : [])) ? 'selected' : '' }}>{{ $service->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $staff->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
    </div>
</div>
BLADE);

createFile($basePath . '/resources/views/admin/staff/show.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', $staff->name)
@section('page-title', 'Staff Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;">
                    {{ strtoupper(substr($staff->name, 0, 2)) }}
                </div>
                <h5>{{ $staff->name }}</h5>
                <span class="badge bg-primary">{{ ucfirst($staff->role) }}</span>
                <span class="badge bg-{{ $staff->is_active ? 'success' : 'danger' }}">{{ $staff->is_active ? 'Active' : 'Inactive' }}</span>
                <hr>
                <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $staff->email }}</p>
                <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $staff->phone ?? 'N/A' }}</p>
                <p class="mb-1"><i class="bi bi-building me-2"></i>{{ $staff->branch?->name ?? 'N/A' }}</p>
                @if($staff->staffProfile)
                    <p class="mb-1"><i class="bi bi-star me-2"></i>{{ $staff->staffProfile->specialization ?? 'N/A' }}</p>
                    <p class="mb-0"><i class="bi bi-briefcase me-2"></i>{{ $staff->staffProfile->experience_years }} years exp.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Services Offered</h6></div>
            <div class="card-body">
                @forelse($staff->staffServices as $service)
                    <span class="badge bg-info me-1 mb-1">{{ $service->name }}</span>
                @empty
                    <span class="text-muted">No services assigned</span>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Recent Appointments</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Date</th><th>Customer</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($staff->appointments as $apt)
                        <tr>
                            <td>{{ $apt->appointment_date->format('M d, Y') }} {{ $apt->start_time }}</td>
                            <td>{{ $apt->customer?->name }}</td>
                            <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No appointments yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
BLADE);

// ═══════════════════════════════════════
// CUSTOMERS (DataTable)
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/customers/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Customers')
@section('page-title', 'Customer Management')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form id="filter-form" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Loyalty</label>
                <select name="loyalty" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="yes">Loyalty Members</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Customers</h6>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Customer</a>
    </div>
    <div class="card-body">{{ $dataTable->table(['class' => 'table table-hover table-striped w-100']) }}</div>
</div>
@endsection
@push('scripts')
{{ $dataTable->scripts() }}
<script>
$('#filter-form').on('submit', function(e) {
    e.preventDefault();
    window.LaravelDataTables['customers-table'].ajax.url('{!! route("admin.customers.index") !!}?' + $(this).serialize()).load();
});
</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/admin/customers/create.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf
            @include('admin.customers._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Customer</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/customers/edit.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
            @csrf @method('PUT')
            @include('admin.customers._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Customer</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/customers/_form.blade.php', <<<'BLADE'
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', isset($customer) && $customer->date_of_birth ? $customer->date_of_birth->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
            <option value="">Select</option>
            @foreach(['male','female','other'] as $g)
                <option value="{{ $g }}" {{ old('gender', $customer->gender ?? '') == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Branch</label>
        <select name="branch_id" class="form-select">
            <option value="">Select Branch</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ old('branch_id', $customer->branch_id ?? '') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <div class="form-check form-switch mt-4">
            <input type="hidden" name="is_loyalty_member" value="0">
            <input type="checkbox" name="is_loyalty_member" class="form-check-input" value="1" {{ old('is_loyalty_member', $customer->is_loyalty_member ?? false) ? 'checked' : '' }}>
            <label class="form-check-label">Loyalty Member</label>
        </div>
    </div>
    <div class="col-md-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>
</div>
BLADE);

createFile($basePath . '/resources/views/admin/customers/show.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', $customer->name)
@section('page-title', 'Customer Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;">
                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                </div>
                <h5>{{ $customer->name }}</h5>
                @if($customer->is_loyalty_member)
                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>{{ $customer->loyalty_points }} pts</span>
                @endif
                <hr>
                <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $customer->phone ?? 'N/A' }}</p>
                <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $customer->email ?? 'N/A' }}</p>
                <p class="mb-1"><i class="bi bi-building me-2"></i>{{ $customer->branch?->name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Recent Appointments</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Ref</th><th>Date</th><th>Staff</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($customer->appointments as $apt)
                        <tr>
                            <td>{{ $apt->appointment_number }}</td>
                            <td>{{ $apt->appointment_date->format('M d, Y') }}</td>
                            <td>{{ $apt->staff?->name ?? 'N/A' }}</td>
                            <td>${{ number_format($apt->total_amount, 2) }}</td>
                            <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No appointments</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($customer->is_loyalty_member)
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Loyalty Transactions</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Date</th><th>Type</th><th>Points</th><th>Description</th></tr></thead>
                    <tbody>
                        @forelse($customer->loyaltyTransactions->take(10) as $tx)
                        <tr>
                            <td>{{ $tx->created_at->format('M d, Y') }}</td>
                            <td><span class="badge bg-{{ $tx->type === 'earned' ? 'success' : 'danger' }}">{{ ucfirst($tx->type) }}</span></td>
                            <td class="{{ $tx->points > 0 ? 'text-success' : 'text-danger' }} fw-bold">{{ $tx->points > 0 ? '+' : '' }}{{ $tx->points }}</td>
                            <td>{{ $tx->description }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No transactions</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
BLADE);

// ═══════════════════════════════════════
// QUEUE MANAGEMENT
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/queue/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Queue Management')
@section('page-title', 'Queue Management')

@section('content')
@if(!empty($stats))
<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card border-start border-warning border-3"><div class="card-body text-center py-2"><div class="fs-4 fw-bold text-warning">{{ $stats['waiting'] ?? 0 }}</div><div class="text-muted small">Waiting</div></div></div></div>
    <div class="col-md-2"><div class="card border-start border-primary border-3"><div class="card-body text-center py-2"><div class="fs-4 fw-bold text-primary">{{ $stats['serving'] ?? 0 }}</div><div class="text-muted small">Serving</div></div></div></div>
    <div class="col-md-2"><div class="card border-start border-success border-3"><div class="card-body text-center py-2"><div class="fs-4 fw-bold text-success">{{ $stats['completed'] ?? 0 }}</div><div class="text-muted small">Completed</div></div></div></div>
    <div class="col-md-2"><div class="card border-start border-secondary border-3"><div class="card-body text-center py-2"><div class="fs-4 fw-bold text-secondary">{{ $stats['skipped'] ?? 0 }}</div><div class="text-muted small">Skipped</div></div></div></div>
    <div class="col-md-4"><div class="card bg-primary text-white"><div class="card-body text-center py-2"><div class="fs-4 fw-bold">{{ $stats['total'] ?? 0 }}</div><div class="small opacity-75">Total Today</div></div></div></div>
</div>
@endif

<div class="card mb-3">
    <div class="card-body">
        <form id="filter-form" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Staff</label>
                <select name="staff_id" class="form-select form-select-sm">
                    <option value="">All Staff</option>
                    @foreach($staff as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(['waiting','serving','completed','skipped','cancelled'] as $s)<option value="{{ $s }}">{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button></div>
            <div class="col-md-2"><button type="button" class="btn btn-success btn-sm w-100" data-bs-toggle="modal" data-bs-target="#walkInModal"><i class="bi bi-person-plus me-1"></i>Walk-in</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h6 class="mb-0">Today's Queue</h6></div>
    <div class="card-body">{{ $dataTable->table(['class' => 'table table-hover table-striped w-100']) }}</div>
</div>

<!-- Walk-in Modal -->
<div class="modal fade" id="walkInModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.queue.walk-in') }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Add Walk-in Customer</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Customer *</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">Select Customer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Branch *</label>
                        <select name="branch_id" class="form-select" required>
                            @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Staff</label>
                        <select name="staff_id" class="form-select">
                            <option value="">Auto-assign</option>
                            @foreach($staff as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Add to Queue</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{ $dataTable->scripts() }}
<script>
$('#filter-form').on('submit', function(e) {
    e.preventDefault();
    window.LaravelDataTables['queue-table'].ajax.url('{!! route("admin.queue.index") !!}?' + $(this).serialize()).load();
});
$(document).on('click', '.btn-queue-action', function() {
    var action = $(this).data('action');
    var id = $(this).data('id');
    if (!confirm('Are you sure you want to ' + action + ' this queue entry?')) return;
    $.post('/admin/queue/' + id + '/' + action, { _token: $('meta[name="csrf-token"]').attr('content') })
        .done(function() { window.LaravelDataTables['queue-table'].ajax.reload(); })
        .fail(function(xhr) { alert('Error: ' + (xhr.responseJSON?.message || 'Failed')); });
});
</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/admin/queue/display.blade.php', <<<'BLADE'
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="15">
    <title>Queue Display - {{ $branch->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a1a2e; color: #fff; min-height: 100vh; }
        .queue-card { background: rgba(255,255,255,.05); border-radius: 16px; padding: 1.5rem; margin-bottom: 1rem; }
        .now-serving { background: linear-gradient(135deg, #4361ee, #3a0ca3); animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(67,97,238,.4); } 50% { box-shadow: 0 0 0 15px rgba(67,97,238,0); } }
        .queue-number { font-size: 3rem; font-weight: 900; }
        .waiting-number { font-size: 2rem; font-weight: 700; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold">{{ $branch->name }}</h2>
            <p class="text-muted">{{ now()->format('l, M d, Y h:i A') }}</p>
        </div>

        <div class="row g-3 mb-4 text-center">
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold text-warning">{{ $stats['waiting'] }}</div><div>Waiting</div></div></div>
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold text-primary">{{ $stats['serving'] }}</div><div>Serving</div></div></div>
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold text-success">{{ $stats['completed'] }}</div><div>Completed</div></div></div>
            <div class="col-md-3"><div class="queue-card"><div class="fs-1 fw-bold">{{ $stats['total'] }}</div><div>Total</div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <h4 class="mb-3"><i class="bi bi-play-circle me-2"></i>Now Serving</h4>
                @forelse($queues->where('status', 'serving') as $q)
                    <div class="queue-card now-serving d-flex align-items-center justify-content-between">
                        <div>
                            <div class="queue-number">#{{ $q->queue_number }}</div>
                            <div class="fs-5">{{ $q->customer?->name }}</div>
                        </div>
                        <div class="text-end">
                            <div class="opacity-75">Staff</div>
                            <div class="fs-5">{{ $q->staff?->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="queue-card text-center text-muted"><div class="fs-3">No one being served</div></div>
                @endforelse
            </div>
            <div class="col-lg-6">
                <h4 class="mb-3"><i class="bi bi-hourglass-split me-2"></i>Waiting</h4>
                @forelse($queues->where('status', 'waiting') as $q)
                    <div class="queue-card d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="waiting-number text-warning">#{{ $q->queue_number }}</div>
                            <div>{{ $q->customer?->name }}</div>
                        </div>
                        <div class="text-muted">{{ $q->wait_time }}</div>
                    </div>
                @empty
                    <div class="queue-card text-center text-muted"><div class="fs-5">No one waiting</div></div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
BLADE);

// ═══════════════════════════════════════
// PAYMENTS (DataTable)
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/payments/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payments & Revenue')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form id="filter-form" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Staff</label>
                <select name="staff_id" class="form-select form-select-sm">
                    <option value="">All Staff</option>
                    @foreach($staff as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(['pending','paid','failed','refunded','partial'] as $s)<option value="{{ $s }}">{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="date_from" class="form-control form-control-sm"></div>
            <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="date_to" class="form-control form-control-sm"></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button></div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header"><h6 class="mb-0">Payment Records</h6></div>
    <div class="card-body">{{ $dataTable->table(['class' => 'table table-hover table-striped w-100']) }}</div>
</div>
@endsection
@push('scripts')
{{ $dataTable->scripts() }}
<script>
$('#filter-form').on('submit', function(e) {
    e.preventDefault();
    window.LaravelDataTables['payments-table'].ajax.url('{!! route("admin.payments.index") !!}?' + $(this).serialize()).load();
});
</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/admin/payments/show.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Payment Details')
@section('page-title', 'Payment ' . $payment->invoice_number)

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $payment->invoice_number }}</h6>
                <span class="badge bg-{{ $payment->status_badge }} fs-6">{{ ucfirst($payment->payment_status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><p class="mb-1 text-muted small">Customer</p><p class="fw-bold">{{ $payment->customer?->name }}</p></div>
                    <div class="col-md-6"><p class="mb-1 text-muted small">Staff</p><p class="fw-bold">{{ $payment->staff?->name ?? 'N/A' }}</p></div>
                    <div class="col-md-6"><p class="mb-1 text-muted small">Branch</p><p class="fw-bold">{{ $payment->branch?->name }}</p></div>
                    <div class="col-md-6"><p class="mb-1 text-muted small">Payment Method</p><p class="fw-bold">{{ ucfirst($payment->payment_method) }}</p></div>
                    <div class="col-md-6"><p class="mb-1 text-muted small">Paid At</p><p class="fw-bold">{{ $payment->paid_at?->format('M d, Y H:i') ?? 'Not paid' }}</p></div>
                </div>
                <hr>
                <table class="table">
                    <tr><td>Subtotal</td><td class="text-end">${{ number_format($payment->amount, 2) }}</td></tr>
                    <tr><td>Tax</td><td class="text-end">${{ number_format($payment->tax_amount, 2) }}</td></tr>
                    <tr><td>Discount</td><td class="text-end text-danger">-${{ number_format($payment->discount_amount, 2) }}</td></tr>
                    <tr class="fw-bold fs-5"><td>Total</td><td class="text-end text-success">${{ number_format($payment->total_amount, 2) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Actions</h6></div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.payments.invoice', $payment) }}" class="btn btn-primary"><i class="bi bi-receipt me-1"></i>View Invoice</a>
                <a href="{{ route('admin.payments.download', $payment) }}" class="btn btn-outline-primary"><i class="bi bi-download me-1"></i>Download PDF</a>
                @if($payment->payment_status === 'paid')
                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Are you sure you want to refund this payment?')">
                        @csrf
                        <button class="btn btn-danger w-100"><i class="bi bi-arrow-counterclockwise me-1"></i>Refund</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/payments/invoice.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Invoice')
@section('page-title', 'Invoice')

@section('content')
<div class="card" id="invoice">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-6">
                <h3 class="text-primary fw-bold">QueuePro</h3>
                <p class="mb-0">{{ $payment->branch?->name }}</p>
                <p class="mb-0 text-muted">{{ $payment->branch?->address }}</p>
            </div>
            <div class="col-6 text-end">
                <h4>INVOICE</h4>
                <p class="mb-0"><strong>{{ $payment->invoice_number }}</strong></p>
                <p class="mb-0 text-muted">Date: {{ $payment->paid_at?->format('M d, Y') ?? now()->format('M d, Y') }}</p>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-6">
                <h6>Bill To:</h6>
                <p class="mb-0 fw-bold">{{ $payment->customer?->name }}</p>
                <p class="mb-0">{{ $payment->customer?->email }}</p>
                <p class="mb-0">{{ $payment->customer?->phone }}</p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light"><tr><th>Service</th><th>Duration</th><th class="text-end">Price</th></tr></thead>
            <tbody>
                @if($payment->appointment)
                    @foreach($payment->appointment->services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->pivot->duration }} min</td>
                        <td class="text-end">${{ number_format($service->pivot->price, 2) }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
            <tfoot>
                <tr><td colspan="2" class="text-end">Subtotal</td><td class="text-end">${{ number_format($payment->amount, 2) }}</td></tr>
                <tr><td colspan="2" class="text-end">Tax</td><td class="text-end">${{ number_format($payment->tax_amount, 2) }}</td></tr>
                <tr><td colspan="2" class="text-end">Discount</td><td class="text-end">-${{ number_format($payment->discount_amount, 2) }}</td></tr>
                <tr class="fw-bold"><td colspan="2" class="text-end">Total</td><td class="text-end">${{ number_format($payment->total_amount, 2) }}</td></tr>
            </tfoot>
        </table>
        <p class="text-muted small text-center mt-4">Thank you for your business!</p>
    </div>
</div>
<div class="text-center mt-3">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print</button>
    <a href="{{ route('admin.payments.download', $payment) }}" class="btn btn-outline-primary"><i class="bi bi-download me-1"></i>Download PDF</a>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/admin/payments/invoice-pdf.blade.php', <<<'BLADE'
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .header { border-bottom: 2px solid #4361ee; padding-bottom: 10px; margin-bottom: 20px; }
        .company { font-size: 24px; font-weight: bold; color: #4361ee; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .total { font-weight: bold; font-size: 16px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">QueuePro</div>
        <div>{{ $payment->branch?->name }} | {{ $payment->branch?->address }}</div>
    </div>
    <h2>Invoice #{{ $payment->invoice_number }}</h2>
    <p>Date: {{ $payment->paid_at?->format('M d, Y') ?? now()->format('M d, Y') }}</p>
    <p><strong>Customer:</strong> {{ $payment->customer?->name }} | {{ $payment->customer?->email }}</p>
    <table>
        <thead><tr><th>Service</th><th>Duration</th><th class="text-right">Price</th></tr></thead>
        <tbody>
            @if($payment->appointment)
                @foreach($payment->appointment->services as $service)
                <tr><td>{{ $service->name }}</td><td>{{ $service->pivot->duration }} min</td><td class="text-right">${{ number_format($service->pivot->price, 2) }}</td></tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            <tr><td colspan="2" class="text-right">Subtotal</td><td class="text-right">${{ number_format($payment->amount, 2) }}</td></tr>
            <tr><td colspan="2" class="text-right">Tax</td><td class="text-right">${{ number_format($payment->tax_amount, 2) }}</td></tr>
            <tr><td colspan="2" class="text-right">Discount</td><td class="text-right">-${{ number_format($payment->discount_amount, 2) }}</td></tr>
            <tr class="total"><td colspan="2" class="text-right">Total</td><td class="text-right">${{ number_format($payment->total_amount, 2) }}</td></tr>
        </tfoot>
    </table>
    <p class="text-center" style="margin-top:30px;color:#999;">Thank you for your business!</p>
</body>
</html>
BLADE);

// ═══════════════════════════════════════
// REPORTS
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/reports/index.blade.php', <<<'BLADE'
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
BLADE);

// ═══════════════════════════════════════
// SETTINGS
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/admin/settings/index.blade.php', <<<'BLADE'
@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <div class="card mb-3">
        <div class="card-header"><h6 class="mb-0">General Settings</h6></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Business Name</label>
                    <input type="hidden" name="settings[0][key]" value="business_name">
                    <input type="hidden" name="settings[0][group]" value="general">
                    <input type="text" name="settings[0][value]" class="form-control" value="{{ App\Models\Setting::getValue('business_name') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Default Slot Duration (minutes)</label>
                    <input type="hidden" name="settings[1][key]" value="slot_duration">
                    <input type="hidden" name="settings[1][group]" value="booking">
                    <input type="number" name="settings[1][value]" class="form-control" value="{{ App\Models\Setting::getValue('slot_duration', 'booking', null, 30) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tax Rate (%)</label>
                    <input type="hidden" name="settings[2][key]" value="tax_rate">
                    <input type="hidden" name="settings[2][group]" value="payment">
                    <input type="number" name="settings[2][value]" class="form-control" step="0.01" value="{{ App\Models\Setting::getValue('tax_rate', 'payment', null, 10) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Loyalty Points per $1</label>
                    <input type="hidden" name="settings[3][key]" value="points_per_dollar">
                    <input type="hidden" name="settings[3][group]" value="loyalty">
                    <input type="number" name="settings[3][value]" class="form-control" value="{{ App\Models\Setting::getValue('points_per_dollar', 'loyalty', null, 1) }}">
                </div>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Settings</button>
</form>
@endsection
BLADE);

// ═══════════════════════════════════════
// CUSTOMER PORTAL
// ═══════════════════════════════════════

createFile($basePath . '/resources/views/customer/dashboard.blade.php', <<<'BLADE'
@extends('layouts.customer')
@section('title', 'My Dashboard')

@section('content')
<h4 class="mb-4">Welcome back, {{ $customer->name }}!</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-primary">{{ $totalAppointments }}</div><div class="text-muted small">Total Appointments</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-success">${{ number_format($totalSpent, 2) }}</div><div class="text-muted small">Total Spent</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body text-center"><div class="fs-3 fw-bold text-warning">{{ $customer->loyalty_points }}</div><div class="text-muted small">Loyalty Points</div></div></div></div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <a href="{{ route('customer.appointments.create') }}" class="text-white text-decoration-none">
                    <div class="fs-3"><i class="bi bi-plus-circle"></i></div>
                    <div>Book Appointment</div>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Upcoming Appointments</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Date</th><th>Branch</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($upcomingAppointments as $apt)
                        <tr>
                            <td><a href="{{ route('customer.appointments.show', $apt) }}">{{ $apt->appointment_date->format('M d') }} at {{ $apt->start_time }}</a></td>
                            <td>{{ $apt->branch?->name }}</td>
                            <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No upcoming appointments</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Recent History</h6></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Date</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentAppointments as $apt)
                        <tr>
                            <td>{{ $apt->appointment_date->format('M d, Y') }}</td>
                            <td>${{ number_format($apt->total_amount, 2) }}</td>
                            <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No recent appointments</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/customer/appointments/index.blade.php', <<<'BLADE'
@extends('layouts.customer')
@section('title', 'My Appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>My Appointments</h4>
    <a href="{{ route('customer.appointments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Book New</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>Ref</th><th>Date/Time</th><th>Branch</th><th>Services</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td><a href="{{ route('customer.appointments.show', $apt) }}">{{ $apt->appointment_number }}</a></td>
                    <td>{{ $apt->appointment_date->format('M d, Y') }} {{ $apt->start_time }}</td>
                    <td>{{ $apt->branch?->name }}</td>
                    <td>{{ $apt->services->pluck('name')->implode(', ') }}</td>
                    <td>${{ number_format($apt->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                    <td>
                        @if(in_array($apt->status, ['pending', 'confirmed']))
                            <form method="POST" action="{{ route('customer.appointments.cancel', $apt) }}" class="d-inline" onsubmit="return confirm('Cancel this appointment?')">
                                @csrf
                                <button class="btn btn-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No appointments yet. <a href="{{ route('customer.appointments.create') }}">Book your first appointment!</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())<div class="card-footer">{{ $appointments->links() }}</div>@endif
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/customer/appointments/create.blade.php', <<<'BLADE'
@extends('layouts.customer')
@section('title', 'Book Appointment')

@section('content')
<h4 class="mb-4">Book an Appointment</h4>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('customer.appointments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Select Branch *</label>
                    <select name="branch_id" id="branch_select" class="form-select @error('branch_id') is-invalid @enderror" required>
                        <option value="">Choose a branch...</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }} - {{ $branch->city }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Select Staff (optional)</label>
                    <select name="staff_id" id="staff_select" class="form-select">
                        <option value="">Any available staff</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Services *</label>
                    <select name="services[]" id="service_select" class="form-select @error('services') is-invalid @enderror" multiple required>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" data-duration="{{ $service->duration }}" data-price="{{ $service->price }}">{{ $service->name }} ({{ $service->formatted_duration }} - {{ $service->formatted_price }})</option>
                        @endforeach
                    </select>
                    @error('services')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Preferred Date *</label>
                    <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" min="{{ date('Y-m-d') }}" required>
                    @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Preferred Time *</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" required>
                    @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-12">
                    <label class="form-label">Notes (optional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Any special requests...">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-calendar-check me-2"></i>Book Appointment</button>
            </div>
        </form>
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
</script>
@endpush
BLADE);

createFile($basePath . '/resources/views/customer/appointments/show.blade.php', <<<'BLADE'
@extends('layouts.customer')
@section('title', 'Appointment Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $appointment->appointment_number }}</h5>
                <span class="badge bg-{{ $appointment->status_badge }} fs-6">{{ ucfirst(str_replace('_',' ',$appointment->status)) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6"><p class="text-muted mb-0 small">Branch</p><p class="fw-bold">{{ $appointment->branch?->name }}</p></div>
                    <div class="col-6"><p class="text-muted mb-0 small">Staff</p><p class="fw-bold">{{ $appointment->staff?->name ?? 'To be assigned' }}</p></div>
                    <div class="col-6"><p class="text-muted mb-0 small">Date</p><p class="fw-bold">{{ $appointment->appointment_date->format('l, M d, Y') }}</p></div>
                    <div class="col-6"><p class="text-muted mb-0 small">Time</p><p class="fw-bold">{{ $appointment->start_time }} - {{ $appointment->end_time }}</p></div>
                </div>
                <hr>
                <h6>Services</h6>
                @foreach($appointment->services as $service)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>{{ $service->name }} <span class="text-muted">({{ $service->pivot->duration }} min)</span></span>
                        <span class="fw-bold">${{ number_format($service->pivot->price, 2) }}</span>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between py-2 fw-bold fs-5">
                    <span>Total</span>
                    <span class="text-success">${{ number_format($appointment->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        @if($appointment->queue)
        <div class="card mb-3 text-center">
            <div class="card-body">
                <div class="text-muted small">Your Queue Number</div>
                <div class="display-3 fw-bold text-primary">#{{ $appointment->queue->queue_number }}</div>
                <span class="badge bg-{{ $appointment->queue->status_badge }}">{{ ucfirst($appointment->queue->status) }}</span>
            </div>
        </div>
        @endif
        @if(in_array($appointment->status, ['pending', 'confirmed']))
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('customer.appointments.cancel', $appointment) }}" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    <button class="btn btn-danger w-100"><i class="bi bi-x-circle me-1"></i>Cancel Appointment</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
BLADE);

createFile($basePath . '/resources/views/customer/profile/edit.blade.php', <<<'BLADE'
@extends('layouts.customer')
@section('title', 'My Profile')

@section('content')
<h4 class="mb-4">My Profile</h4>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Personal Information</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $customer?->date_of_birth?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                @foreach(['male','female','other'] as $g)
                                    <option value="{{ $g }}" {{ old('gender', $customer?->gender) == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $customer?->address) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-3"><button type="submit" class="btn btn-primary">Save Changes</button></div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Change Password</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.profile.password') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-12"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>@error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">New Password</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
                    </div>
                    <div class="mt-3"><button type="submit" class="btn btn-warning">Change Password</button></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h5>{{ $user->name }}</h5>
                <p class="text-muted">{{ $user->email }}</p>
                @if($customer?->is_loyalty_member)
                    <div class="alert alert-warning py-2 mb-0">
                        <i class="bi bi-star-fill me-1"></i>Loyalty Points: <strong>{{ $customer->loyalty_points }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
BLADE);

echo "\n✓ All views part 2 generated!\n\n";
