<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    public function processPayment(Appointment $appointment, array $data): Payment
    {
        $taxRate = 0.10; // 10% tax - configurable via settings
        $amount = $appointment->total_amount;
        $discount = $data['discount_amount'] ?? 0;
        $taxableAmount = $amount - $discount;
        $tax = round($taxableAmount * $taxRate, 2);
        $total = $taxableAmount + $tax;

        $payment = Payment::create([
            'appointment_id' => $appointment->id,
            'customer_id' => $appointment->customer_id,
            'branch_id' => $appointment->branch_id,
            'staff_id' => $appointment->staff_id,
            'amount' => $amount,
            'tax_amount' => $tax,
            'discount_amount' => $discount,
            'total_amount' => $total,
            'payment_method' => $data['payment_method'],
            'payment_status' => 'paid',
            'paid_at' => now(),
            'notes' => $data['notes'] ?? null,
        ]);

        // Create invoice
        $this->createInvoice($payment);

        // Award loyalty points
        $this->loyaltyService->awardPointsForPayment($payment);

        return $payment;
    }

    private function createInvoice(Payment $payment): Invoice
    {
        return Invoice::create([
            'payment_id' => $payment->id,
            'customer_id' => $payment->customer_id,
            'branch_id' => $payment->branch_id,
            'subtotal' => $payment->amount,
            'tax' => $payment->tax_amount,
            'discount' => $payment->discount_amount,
            'total' => $payment->total_amount,
            'status' => 'paid',
            'due_date' => now()->toDateString(),
            'paid_date' => now()->toDateString(),
        ]);
    }

    public function refundPayment(Payment $payment): Payment
    {
        $payment->update(['payment_status' => 'refunded']);

        if ($payment->invoice) {
            $payment->invoice->update(['status' => 'cancelled']);
        }

        return $payment;
    }
}