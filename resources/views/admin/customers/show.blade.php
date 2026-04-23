@extends('layouts.app')
@section('title', $customer->name)
@section('page-title', 'Customer Details')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body p-4">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;font-weight:700;background:linear-gradient(135deg, #0dcaf0 0%, #0d6efd 100%);color:white;">
                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                </div>
                <h5 class="mb-1">{{ $customer->name }}</h5>
                @if($customer->is_loyalty_member)
                <div class="rounded-3 p-2 mt-2 mb-2" style="background: linear-gradient(135deg, #f59e0b22, #f59e0b11);">
                    <i class="bi bi-star-fill text-warning me-1"></i><span class="fw-bold">{{ $customer->loyalty_points }} pts</span>
                </div>
                @endif
                <hr>
                <div class="text-start">
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-telephone text-muted me-2" style="width:20px;"></i><span class="small">{{ $customer->phone ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center mb-2"><i class="bi bi-envelope text-muted me-2" style="width:20px;"></i><span class="small">{{ $customer->email ?? 'N/A' }}</span></div>
                    <div class="d-flex align-items-center"><i class="bi bi-building text-muted me-2" style="width:20px;"></i><span class="small">{{ $customer->branch?->name ?? 'N/A' }}</span></div>
                </div>
                <div class="mt-3"><a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit Customer</a></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h6>Recent Appointments</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Reference</th><th>Date</th><th>Staff</th><th class="text-end">Amount</th><th class="text-center">Status</th></tr></thead>
                        <tbody>
                            @forelse($customer->appointments as $apt)
                            <tr>
                                <td class="fw-medium">{{ $apt->appointment_number }}</td>
                                <td>{{ $apt->appointment_date->format('M d, Y') }}</td>
                                <td>{{ $apt->staff?->name ?? 'N/A' }}</td>
                                <td class="text-end fw-medium">${{ number_format($apt->total_amount, 2) }}</td>
                                <td class="text-center"><span class="badge bg-{{ $apt->status_badge }}">{{ ucfirst($apt->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5"><div class="empty-state py-4"><i class="bi bi-calendar-x"></i><p>No appointments found.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if($customer->is_loyalty_member)
        <div class="card">
            <div class="card-header"><h6>Loyalty Transactions</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Date</th><th>Type</th><th class="text-end">Points</th><th>Description</th></tr></thead>
                        <tbody>
                            @forelse($customer->loyaltyTransactions->take(10) as $tx)
                            <tr>
                                <td>{{ $tx->created_at->format('M d, Y') }}</td>
                                <td><span class="badge bg-{{ $tx->type === 'earned' ? 'success' : 'danger' }}">{{ ucfirst($tx->type) }}</span></td>
                                <td class="text-end {{ $tx->points > 0 ? 'text-success' : 'text-danger' }} fw-bold">{{ $tx->points > 0 ? '+' : '' }}{{ $tx->points }}</td>
                                <td>{{ $tx->description }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4"><div class="empty-state py-4"><i class="bi bi-star"></i><p>No loyalty transactions yet.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection