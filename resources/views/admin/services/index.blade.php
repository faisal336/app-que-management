@extends('layouts.app')
@section('title', 'Services')
@section('page-title', 'Services')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6>All Services</h6>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Service</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Duration</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Bookings</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td class="fw-medium">{{ $service->name }}</td>
                        <td><span class="badge bg-light text-dark">{{ $service->category ?? 'N/A' }}</span></td>
                        <td>{{ $service->formatted_duration }}</td>
                        <td class="text-end fw-medium">{{ $service->formatted_price }}</td>
                        <td class="text-center">{{ $service->appointments_count }}</td>
                        <td class="text-center"><span class="badge bg-{{ $service->is_active ? 'success' : 'danger' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="d-inline" onsubmit="return confirm('Delete this service?')">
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
                                <i class="bi bi-grid"></i>
                                <p>No services found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
        <div class="card-footer d-flex justify-content-center py-3">{{ $services->links() }}</div>
    @endif
</div>
@endsection