<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\AppointmentService;
use App\Models\Branch;
use App\Models\Service;
use App\Models\User;
use App\Models\Customer;
use App\Models\Appointment;
use Illuminate\Http\Request;

class CustomerAppointmentController extends Controller
{
    public function __construct(private AppointmentService $appointmentService) {}

    public function index()
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();
        $appointments = Appointment::where('customer_id', $customer->id)
            ->with(['branch', 'staff', 'services'])
            ->latest('appointment_date')
            ->paginate(10);

        return view('customer.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        $services = Service::active()->get();
        return view('customer.appointments.create', compact('branches', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'staff_id' => 'nullable|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $customer = Customer::where('user_id', auth()->id())->firstOrFail();

        $appointment = $this->appointmentService->createAppointment([
            ...$request->only(['branch_id', 'staff_id', 'appointment_date', 'start_time', 'services', 'notes']),
            'customer_id' => $customer->id,
            'source' => 'online',
        ]);

        return redirect()->route('customer.appointments.index')
            ->with('success', 'Appointment booked! Ref: ' . $appointment->appointment_number);
    }

    public function show(Appointment $appointment)
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();

        if ($appointment->customer_id !== $customer->id) {
            abort(403);
        }

        $appointment->load(['branch', 'staff', 'services', 'queue', 'payment']);
        return view('customer.appointments.show', compact('appointment'));
    }

    public function cancel(Appointment $appointment)
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();

        if ($appointment->customer_id !== $customer->id) {
            abort(403);
        }

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $this->appointmentService->updateStatus($appointment, 'cancelled');

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    public function getStaffByBranch(string $branchId)
    {
        $staff = User::where('branch_id', $branchId)->staff()->active()->get(['id', 'name']);
        return response()->json($staff);
    }

    public function getServicesByBranch(string $branchId)
    {
        $services = Service::whereHas('branches', fn($q) => $q->where('branches.id', $branchId))
            ->active()
            ->get(['id', 'name', 'duration', 'price']);
        return response()->json($services);
    }
}