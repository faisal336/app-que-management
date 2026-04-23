<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\DataTables\AppointmentDataTable;
use App\Services\AppointmentService;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\User;
use App\Models\Service;
use App\Models\Customer;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentService $appointmentService) {}

    public function index(AppointmentDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        $staff = User::staff()->active()->get();
        return $dataTable->render('admin.appointments.index', compact('branches', 'staff'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        $staff = User::staff()->active()->get();
        $services = Service::active()->get();
        $customers = Customer::orderBy('name')->get();
        return view('admin.appointments.create', compact('branches', 'staff', 'services', 'customers'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $appointment = $this->appointmentService->createAppointment($request->validated());
        return redirect()->route('admin.appointments.show', $appointment)->with('success', 'Appointment created successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['customer', 'staff', 'branch', 'services', 'queue', 'payment', 'reminders', 'teleconsultation']);
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $branches = Branch::active()->get();
        $staff = User::staff()->active()->get();
        $services = Service::active()->get();
        $customers = Customer::orderBy('name')->get();
        $appointment->load('services');
        return view('admin.appointments.edit', compact('appointment', 'branches', 'staff', 'services', 'customers'));
    }

    public function update(StoreAppointmentRequest $request, Appointment $appointment)
    {
        $services = Service::whereIn('id', $request->services)->get();
        $totalDuration = $services->sum('duration');
        $totalAmount = $services->sum('price');

        $startTime = \Carbon\Carbon::parse($request->start_time);
        $endTime = $startTime->copy()->addMinutes($totalDuration);

        $appointment->update([
            'customer_id' => $request->customer_id,
            'staff_id' => $request->staff_id,
            'branch_id' => $request->branch_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $startTime->format('H:i'),
            'end_time' => $endTime->format('H:i'),
            'total_amount' => $totalAmount,
            'source' => $request->source ?? $appointment->source,
            'notes' => $request->notes,
        ]);

        $syncData = [];
        foreach ($services as $service) {
            $syncData[$service->id] = [
                'price' => $service->price,
                'duration' => $service->duration,
            ];
        }
        $appointment->services()->sync($syncData);

        return redirect()->route('admin.appointments.show', $appointment)->with('success', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->json(['success' => true]);
    }

    public function updateStatus(Appointment $appointment, string $status)
    {
        $this->appointmentService->updateStatus($appointment, $status);
        return back()->with('success', 'Appointment status updated to ' . ucfirst($status));
    }

    public function getAvailableSlots()
    {
        $request = request();
        $slots = $this->appointmentService->getAvailableSlots(
            $request->branch_id,
            $request->staff_id,
            $request->date,
            (int) $request->duration
        );
        return response()->json($slots);
    }
}