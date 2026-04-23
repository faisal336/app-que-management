<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Branch Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $branch->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $branch->email ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $branch->address ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" value="{{ old('city', $branch->city ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">State</label>
        <input type="text" name="state" class="form-control" value="{{ old('state', $branch->state ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Zip Code</label>
        <input type="text" name="zip_code" class="form-control" value="{{ old('zip_code', $branch->zip_code ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $branch->phone ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Opening Time *</label>
        <input type="time" name="opening_time" class="form-control" value="{{ old('opening_time', isset($branch) ? \Carbon\Carbon::parse($branch->opening_time)->format('H:i') : '09:00') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Closing Time *</label>
        <input type="time" name="closing_time" class="form-control" value="{{ old('closing_time', isset($branch) ? \Carbon\Carbon::parse($branch->closing_time)->format('H:i') : '18:00') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Timezone *</label>
        <select name="timezone" class="form-select" required>
            @foreach(timezone_identifiers_list() as $tz)
                <option value="{{ $tz }}" {{ old('timezone', $branch->timezone ?? 'UTC') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $branch->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
    </div>
</div>