<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Service Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name ?? '') }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" value="{{ old('category', $service->category ?? '') }}" placeholder="e.g., Hair, Spa, Dental">
    </div>
    <div class="col-md-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="2">{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Duration (minutes) *</label>
        <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $service->duration ?? 30) }}" min="5" max="480" required>
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Price ($) *</label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $service->price ?? 0) }}" min="0" step="0.01" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
    </div>
    <div class="col-md-12">
        <label class="form-label">Available at Branches</label>
        <select name="branches[]" class="form-select select2" multiple>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" {{ in_array($branch->id, old('branches', isset($service) ? $service->branches->pluck('id')->toArray() : [])) ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
</div>