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