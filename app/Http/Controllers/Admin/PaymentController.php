<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\DataTables\PaymentDataTable;
use App\Services\PaymentService;
use App\Models\Payment;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function index(PaymentDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        $staff = User::staff()->active()->get();
        return $dataTable->render('admin.payments.index', compact('branches', 'staff'));
    }

    public function store(StorePaymentRequest $request)
    {
        $appointment = Appointment::findOrFail($request->appointment_id);
        $payment = $this->paymentService->processPayment($appointment, $request->validated());
        return redirect()->route('admin.payments.show', $payment)->with('success', 'Payment processed successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['customer', 'staff', 'branch', 'appointment.services', 'invoice']);
        return view('admin.payments.show', compact('payment'));
    }

    public function invoice(Payment $payment)
    {
        $payment->load(['customer', 'staff', 'branch', 'appointment.services', 'invoice']);
        return view('admin.payments.invoice', compact('payment'));
    }

    public function downloadInvoice(Payment $payment)
    {
        $payment->load(['customer', 'staff', 'branch', 'appointment.services', 'invoice']);
        $pdf = Pdf::loadView('admin.payments.invoice-pdf', compact('payment'));
        return $pdf->download("Invoice-{$payment->invoice_number}.pdf");
    }

    public function refund(Payment $payment)
    {
        $this->paymentService->refundPayment($payment);
        return back()->with('success', 'Payment refunded successfully.');
    }
}