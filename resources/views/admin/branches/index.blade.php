@extends('layouts.app')
@section('title', 'Branches')
@section('page-title', 'Branches')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6>All Branches</h6>
        <a href="{{ route('admin.branches.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Branch</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>City</th>
                        <th>Phone</th>
                        <th class="text-center">Staff</th>
                        <th class="text-center">Appointments</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $branch)
                    <tr>
                        <td class="fw-medium">{{ $branch->name }}</td>
                        <td>{{ $branch->city ?? 'N/A' }}</td>
                        <td>{{ $branch->phone ?? 'N/A' }}</td>
                        <td class="text-center"><span class="badge bg-info bg-opacity-10 text-info">{{ $branch->staff_count }}</span></td>
                        <td class="text-center">{{ $branch->appointments_count }}</td>
                        <td class="text-center"><span class="badge bg-{{ $branch->is_active ? 'success' : 'danger' }}">{{ $branch->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.branches.show', $branch) }}" class="btn btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.branches.edit', $branch) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.branches.destroy', $branch) }}" class="d-inline" onsubmit="return confirm('Delete this branch?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-building"></i>
                                <p>No branches found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($branches->hasPages())
        <div class="card-footer d-flex justify-content-center py-3">{{ $branches->links() }}</div>
    @endif
</div>
@endsection