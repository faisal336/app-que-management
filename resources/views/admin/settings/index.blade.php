@extends('layouts.app')
@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="card mb-3">
                <div class="card-header"><h6>General Settings</h6></div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Business Name</label>
                            <input type="hidden" name="settings[0][key]" value="business_name">
                            <input type="hidden" name="settings[0][group]" value="general">
                            <input type="text" name="settings[0][value]" class="form-control" value="{{ App\Models\Setting::getValue('business_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Default Slot Duration (minutes)</label>
                            <input type="hidden" name="settings[1][key]" value="slot_duration">
                            <input type="hidden" name="settings[1][group]" value="booking">
                            <input type="number" name="settings[1][value]" class="form-control" value="{{ App\Models\Setting::getValue('slot_duration', 'booking', null, 30) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Tax Rate (%)</label>
                            <input type="hidden" name="settings[2][key]" value="tax_rate">
                            <input type="hidden" name="settings[2][group]" value="payment">
                            <input type="number" name="settings[2][value]" class="form-control" step="0.01" value="{{ App\Models\Setting::getValue('tax_rate', 'payment', null, 10) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Loyalty Points per $1</label>
                            <input type="hidden" name="settings[3][key]" value="points_per_dollar">
                            <input type="hidden" name="settings[3][group]" value="loyalty">
                            <input type="number" name="settings[3][value]" class="form-control" value="{{ App\Models\Setting::getValue('points_per_dollar', 'loyalty', null, 1) }}">
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Settings</button>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6>About</h6></div>
            <div class="card-body">
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Application</span>
                    <span class="fw-medium">QueuePro</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Version</span>
                    <span class="fw-medium">1.0.0</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Framework</span>
                    <span class="fw-medium">Laravel {{ app()->version() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection