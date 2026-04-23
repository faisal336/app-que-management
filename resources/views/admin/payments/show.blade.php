@extends('layouts.app')
@section('title', 'Payment Details')
@section('page-title', 'Payment ' . $payment->invoice_number)

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6>{{ $payment->invoice_number }}</h6>
                <span class="badge bg-{{ $payment->status_badge }} fs-6 px-3 py-2">{{ ucfirst($payment->payment_status) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Customer</div><div class="fw-medium"><i class="bi bi-person me-1 text-primary"></i>{{ $payment->customer?->name }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Staff</div><div class="fw-medium"><i class="bi bi-person-badge me-1 text-primary"></i>{{ $payment->staff?->name ?? 'N/A' }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Branch</div><div class="fw-medium"><i class="bi bi-building me-1 text-primary"></i>{{ $payment->branch?->name }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Payment Method</div><div class="fw-medium"><i class="bi bi-credit-card me-1 text-primary"></i>{{ ucfirst($payment->payment_method) }}</div></div>
                    <div class="col-md-6"><div class="text-muted small text-uppercase mb-1">Paid At</div><div class="fw-medium"><i class="bi bi-calendar3 me-1 text-primary"></i>{{ $payment->paid_at?->format('M d, Y H:i') ?? 'Not paid' }}</div></div>
                </div>
                <hr>
                <div class="border rounded-3 overflow-hidden">
                    <div class="d-flex justify-content-between p-3 border-bottom"><span>Subtotal</span><span class="fw-medium">${{ number_format($payment->amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between p-3 border-bottom"><span>Tax</span><span class="fw-medium">${{ number_format($payment->tax_amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between p-3 border-bottom"><span>Discount</span><span class="fw-medium text-danger">-${{ number_format($payment->discount_amount, 2) }}</span></div>
                    <div class="d-flex justify-content-between p-3 bg-light"><span class="fw-bold fs-5">Total</span><span class="fw-bold fs-5 text-success">${{ number_format($payment->total_amount, 2) }}</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6>Actions</h6></div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.payments.invoice', $payment) }}" class="btn btn-primary"><i class="bi bi-receipt me-1"></i>View Invoice</a>
                <a href="{{ route('admin.payments.download', $payment) }}" class="btn btn-outline-primary"><i class="bi bi-download me-1"></i>Download PDF</a>
                @if($payment->payment_status === 'paid')
                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" onsubmit="return confirm('Are you sure you want to refund this payment?')">
                        @csrf
                        <button class="btn btn-outline-danger w-100"><i class="bi bi-arrow-counterclockwise me-1"></i>Refund</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection