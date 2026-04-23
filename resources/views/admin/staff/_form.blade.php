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