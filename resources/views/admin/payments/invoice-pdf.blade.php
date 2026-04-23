<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .header { border-bottom: 2px solid #4361ee; padding-bottom: 10px; margin-bottom: 20px; }
        .company { font-size: 24px; font-weight: bold; color: #4361ee; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .total { font-weight: bold; font-size: 16px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">QueuePro</div>
        <div>{{ $payment->branch?->name }} | {{ $payment->branch?->address }}</div>
    </div>
    <h2>Invoice #{{ $payment->invoice_number }}</h2>
    <p>Date: {{ $payment->paid_at?->format('M d, Y') ?? now()->format('M d, Y') }}</p>
    <p><strong>Customer:</strong> {{ $payment->customer?->name }} | {{ $payment->customer?->email }}</p>
    <table>
        <thead><tr><th>Service</th><th>Duration</th><th class="text-right">Price</th></tr></thead>
        <tbody>
            @if($payment->appointment)
                @foreach($payment->appointment->services as $service)
                <tr><td>{{ $service->name }}</td><td>{{ $service->pivot->duration }} min</td><td class="text-right">${{ number_format($service->pivot->price, 2) }}</td></tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            <tr><td colspan="2" class="text-right">Subtotal</td><td class="text-right">${{ number_format($payment->amount, 2) }}</td></tr>
            <tr><td colspan="2" class="text-right">Tax</td><td class="text-right">${{ number_format($payment->tax_amount, 2) }}</td></tr>
            <tr><td colspan="2" class="text-right">Discount</td><td class="text-right">-${{ number_format($payment->discount_amount, 2) }}</td></tr>
            <tr class="total"><td colspan="2" class="text-right">Total</td><td class="text-right">${{ number_format($payment->total_amount, 2) }}</td></tr>
        </tfoot>
    </table>
    <p class="text-center" style="margin-top:30px;color:#999;">Thank you for your business!</p>
</body>
</html>