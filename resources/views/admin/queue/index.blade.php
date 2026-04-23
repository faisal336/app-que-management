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