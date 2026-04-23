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