@extends('layouts.customer')
@section('title', 'My Profile')

@section('content')
<div class="page-header">
    <h4>My Profile</h4>
    <p class="text-muted mb-0">Manage your personal information and account settings.</p>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6>Personal Information</h6></div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('customer.profile.update') }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Date of Birth</label>
                            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $customer?->date_of_birth?->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                @foreach(['male','female','other'] as $g)
                                    <option value="{{ $g }}" {{ old('gender', $customer?->gender) == $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $customer?->address) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h6>Change Password</h6></div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('customer.profile.password') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-medium">Current Password</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">New Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-warning"><i class="bi bi-shield-lock me-1"></i>Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body p-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:90px;height:90px;font-size:2rem;font-weight:700;background:linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);color:white;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-3">{{ $user->email }}</p>
                @if($user->phone)
                <p class="text-muted small mb-3"><i class="bi bi-telephone me-1"></i>{{ $user->phone }}</p>
                @endif
                @if($customer?->is_loyalty_member)
                <div class="rounded-3 p-3" style="background: linear-gradient(135deg, #f59e0b22, #f59e0b11);">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="fw-bold">{{ $customer->loyalty_points }} Points</span>
                    </div>
                    <div class="text-muted small mt-1">Loyalty Member</div>
                </div>
                @endif
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <div class="text-muted small mb-2"><i class="bi bi-info-circle me-1"></i>Account Info</div>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Member since</span>
                    <span class="fw-medium">{{ $user->created_at->format('M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Email</span>
                    <span class="fw-medium">{{ $user->email }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection