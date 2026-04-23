@extends('layouts.app')
@section('title', 'Invoice')
@section('page-title', 'Invoice')

@section('content')
<div class="card" id="invoice">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-6">
                <h3 class="text-primary fw-bold">QueuePro</h3>
                <p class="mb-0">{{ $payment->branch?->name }}</p>
                <p class="mb-0 text-muted">{{ $payment->branch?->address }}</p>
            </div>
            <div class="col-6 text-end">
                <h4>INVOICE</h4>
                <p class="mb-0"><strong>{{ $payment->invoice_number }}</strong></p>
                <p class="mb-0 text-muted">Date: {{ $payment->paid_at?->format('M d, Y') ?? now()->format('M d, Y') }}</p>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-6">
                <h6>Bill To:</h6>
                <p class="mb-0 fw-bold">{{ $payment->customer?->name }}</p>
                <p class="mb-0">{{ $payment->customer?->email }}</p>
                <p class="mb-0">{{ $payment->customer?->phone }}</p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light"><tr><th>Service</th><th>Duration</th><th class="text-end">Price</th></tr></thead>
            <tbody>
                @if($payment->appointment)
                    @foreach($payment->appointment->services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->pivot->duration }} min</td>
                        <td class="text-end">${{ number_format($service->pivot->price, 2) }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
            <tfoot>
                <tr><td colspan="2" class="text-end">Subtotal</td><td class="text-end">${{ number_format($payment->amount, 2) }}</td></tr>
                <tr><td colspan="2" class="text-end">Tax</td><td class="text-end">${{ number_format($payment->tax_amount, 2) }}</td></tr>
                <tr><td colspan="2" class="text-end">Discount</td><td class="text-end">-${{ number_format($payment->discount_amount, 2) }}</td></tr>
                <tr class="fw-bold"><td colspan="2" class="text-end">Total</td><td class="text-end">${{ number_format($payment->total_amount, 2) }}</td></tr>
            </tfoot>
        </table>
        <p class="text-muted small text-center mt-4">Thank you for your business!</p>
    </div>
</div>
<div class="text-center mt-3">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print</button>
    <a href="{{ route('admin.payments.download', $payment) }}" class="btn btn-outline-primary"><i class="bi bi-download me-1"></i>Download PDF</a>
</div>
@endsection