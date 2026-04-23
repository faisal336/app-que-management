<?php
/**
 * Controller Generator for Appointment & Queue Management System
 * Run: php stubs/generate_controllers.php
 */

$basePath = dirname(__DIR__);

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($path, $content);
    echo "  Created: " . str_replace(dirname(__DIR__) . '/', '', $path) . "\n";
}

echo "\n=== Generating Controllers ===\n\n";

// ─── Auth Controllers ───

createFile($basePath . '/app/Http/Controllers/Auth/LoginController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been deactivated.']);
            }

            return redirect()->intended($this->redirectPath($user));
        }

        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectPath($user): string
    {
        return match ($user->role) {
            'super_admin', 'admin' => route('admin.dashboard'),
            'staff' => route('admin.dashboard'),
            'receptionist' => route('admin.queue.index'),
            'customer' => route('customer.dashboard'),
            default => route('login'),
        };
    }
}
PHP);

createFile($basePath . '/app/Http/Controllers/Auth/RegisterController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'is_active' => true,
        ]);

        Customer::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard');
    }
}
PHP);

// ─── Admin Dashboard Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/DashboardController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\Branch;

class DashboardController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index()
    {
        $user = auth()->user();
        $branchId = $user->isSuperAdmin() ? null : $user->branch_id;

        $stats = $this->reportService->getDashboardStats($branchId);
        $revenueChart = $this->reportService->getRevenueChart($branchId);
        $appointmentsByStatus = $this->reportService->getAppointmentsByStatus($branchId);
        $topServices = $this->reportService->getTopServices($branchId);
        $branches = Branch::active()->get();

        return view('admin.dashboard', compact(
            'stats', 'revenueChart', 'appointmentsByStatus', 'topServices', 'branches'
        ));
    }
}
PHP);

// ─── Branch Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/BranchController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBranchRequest;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount(['staff', 'appointments', 'customers'])->paginate(15);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(StoreBranchRequest $request)
    {
        Branch::create($request->validated());
        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully.');
    }

    public function show(Branch $branch)
    {
        $branch->load(['staff', 'services', 'workingHours']);
        $branch->loadCount(['appointments', 'customers', 'payments']);
        return view('admin.branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(StoreBranchRequest $request, Branch $branch)
    {
        $branch->update($request->validated());
        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('admin.branches.index')->with('success', 'Branch deleted successfully.');
    }
}
PHP);

// ─── Service Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/ServiceController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use App\Models\Branch;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('appointments')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        return view('admin.services.create', compact('branches'));
    }

    public function store(StoreServiceRequest $request)
    {
        $service = Service::create($request->validated());

        if ($request->has('branches')) {
            $service->branches()->sync($request->branches);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $branches = Branch::active()->get();
        $service->load('branches');
        return view('admin.services.edit', compact('service', 'branches'));
    }

    public function update(StoreServiceRequest $request, Service $service)
    {
        $service->update($request->validated());

        if ($request->has('branches')) {
            $service->branches()->sync($request->branches);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
PHP);

// ─── Staff Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/StaffController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStaffRequest;
use App\DataTables\StaffDataTable;
use App\Models\User;
use App\Models\StaffProfile;
use App\Models\Branch;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(StaffDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        return $dataTable->render('admin.staff.index', compact('branches'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        $services = Service::active()->get();
        return view('admin.staff.create', compact('branches', 'services'));
    }

    public function store(StoreStaffRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'is_active' => $request->boolean('is_active', true),
        ]);

        StaffProfile::create([
            'user_id' => $user->id,
            'specialization' => $request->specialization,
            'bio' => $request->bio,
            'experience_years' => $request->experience_years ?? 0,
            'max_daily_appointments' => $request->max_daily_appointments ?? 20,
        ]);

        if ($request->has('services')) {
            $user->staffServices()->sync($request->services);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff member created successfully.');
    }

    public function show(User $staff)
    {
        $staff->load(['branch', 'staffProfile', 'staffServices', 'appointments' => fn($q) => $q->latest()->limit(10)]);
        return view('admin.staff.show', compact('staff'));
    }

    public function edit(User $staff)
    {
        $branches = Branch::active()->get();
        $services = Service::active()->get();
        $staff->load(['staffProfile', 'staffServices']);
        return view('admin.staff.edit', compact('staff', 'branches', 'services'));
    }

    public function update(StoreStaffRequest $request, User $staff)
    {
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $staff->update($userData);

        $staff->staffProfile()->updateOrCreate(
            ['user_id' => $staff->id],
            [
                'specialization' => $request->specialization,
                'bio' => $request->bio,
                'experience_years' => $request->experience_years ?? 0,
                'max_daily_appointments' => $request->max_daily_appointments ?? 20,
            ]
        );

        if ($request->has('services')) {
            $staff->staffServices()->sync($request->services);
        }

        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(User $staff)
    {
        $staff->delete();
        return response()->json(['success' => true]);
    }
}
PHP);

// ─── Customer Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/CustomerController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\DataTables\CustomerDataTable;
use App\Models\Customer;
use App\Models\Branch;

class CustomerController extends Controller
{
    public function index(CustomerDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        return $dataTable->render('admin.customers.index', compact('branches'));
    }

    public function create()
    {
        $branches = Branch::active()->get();
        return view('admin.customers.create', compact('branches'));
    }

    public function store(StoreCustomerRequest $request)
    {
        Customer::create($request->validated());
        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['branch', 'appointments' => fn($q) => $q->latest()->limit(10), 'payments', 'loyaltyTransactions']);
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $branches = Branch::active()->get();
        return view('admin.customers.edit', compact('customer', 'branches'));
    }

    public function update(StoreCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());
        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(['success' => true]);
    }
}
PHP);

// ─── Appointment Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/AppointmentController.php', <<<'PHP'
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
                'id' => \Illuminate\Support\Str::uuid(),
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
PHP);

// ─── Queue Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/QueueController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\QueueDataTable;
use App\Services\QueueManagementService;
use App\Models\Queue;
use App\Models\Branch;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function __construct(private QueueManagementService $queueService) {}

    public function index(QueueDataTable $dataTable)
    {
        $branches = Branch::active()->get();
        $staff = User::staff()->active()->get();
        $branchId = auth()->user()->branch_id ?? $branches->first()?->id;
        $stats = $branchId ? $this->queueService->getBranchQueueStats($branchId) : [];

        return $dataTable->render('admin.queue.index', compact('branches', 'staff', 'stats'));
    }

    public function display(Branch $branch)
    {
        $queues = Queue::where('branch_id', $branch->id)
            ->where('queue_date', now()->toDateString())
            ->whereIn('status', ['waiting', 'serving'])
            ->orderBy('status', 'desc')
            ->orderBy('queue_number')
            ->with(['customer', 'staff'])
            ->get();

        $stats = $this->queueService->getBranchQueueStats($branch->id);

        return view('admin.queue.display', compact('branch', 'queues', 'stats'));
    }

    public function addWalkIn(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'branch_id' => 'required|exists:branches,id',
            'staff_id' => 'nullable|exists:users,id',
        ]);

        $queue = $this->queueService->addWalkIn($request->only(['customer_id', 'branch_id', 'staff_id', 'notes']));

        return back()->with('success', "Added to queue. Queue number: #{$queue->queue_number}");
    }

    public function action(Queue $queue, string $action)
    {
        match ($action) {
            'serve' => $this->queueService->callNext($queue->branch_id, $queue->staff_id),
            'complete' => $this->queueService->completeService($queue),
            'skip' => $this->queueService->skipCustomer($queue),
            'cancel' => $this->queueService->cancelQueue($queue),
            default => abort(400, 'Invalid action'),
        };

        return response()->json(['success' => true, 'message' => ucfirst($action) . ' action completed.']);
    }

    public function callNext(Request $request)
    {
        $queue = $this->queueService->callNext(
            $request->branch_id,
            $request->staff_id
        );

        if ($queue) {
            return response()->json(['success' => true, 'queue' => $queue->load('customer')]);
        }

        return response()->json(['success' => false, 'message' => 'No customers waiting in queue.']);
    }
}
PHP);

// ─── Payment Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/PaymentController.php', <<<'PHP'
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
PHP);

// ─── Report Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/ReportController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\Branch;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private ReportService $reportService) {}

    public function index(Request $request)
    {
        $branches = Branch::active()->get();
        $branchId = $request->branch_id;

        $stats = $this->reportService->getDashboardStats($branchId);
        $revenueChart = $this->reportService->getRevenueChart($branchId, 12);
        $appointmentsByStatus = $this->reportService->getAppointmentsByStatus($branchId);
        $topServices = $this->reportService->getTopServices($branchId, 10);

        return view('admin.reports.index', compact('branches', 'stats', 'revenueChart', 'appointmentsByStatus', 'topServices'));
    }
}
PHP);

// ─── Settings Controller ───

createFile($basePath . '/app/Http/Controllers/Admin/SettingController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Branch;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $branches = Branch::active()->get();
        $settings = Setting::whereNull('branch_id')->get()->groupBy('group');
        return view('admin.settings.index', compact('branches', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable|string',
        ]);

        foreach ($request->settings as $setting) {
            Setting::setValue(
                $setting['key'],
                $setting['value'],
                $setting['group'] ?? 'general',
                $setting['branch_id'] ?? null
            );
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}
PHP);

// ─── Customer Portal Controllers ───

createFile($basePath . '/app/Http/Controllers/Customer/CustomerDashboardController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Appointment;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $customer = Customer::where('user_id', $user->id)->first();

        if (!$customer) {
            return redirect()->route('customer.profile.edit')
                ->with('info', 'Please complete your profile first.');
        }

        $upcomingAppointments = Appointment::where('customer_id', $customer->id)
            ->upcoming()
            ->with(['branch', 'staff', 'services'])
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        $recentAppointments = Appointment::where('customer_id', $customer->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['branch', 'staff', 'services'])
            ->latest('appointment_date')
            ->limit(5)
            ->get();

        $totalAppointments = Appointment::where('customer_id', $customer->id)->count();
        $totalSpent = $customer->payments()->where('payment_status', 'paid')->sum('total_amount');

        return view('customer.dashboard', compact(
            'customer', 'upcomingAppointments', 'recentAppointments',
            'totalAppointments', 'totalSpent'
        ));
    }
}
PHP);

createFile($basePath . '/app/Http/Controllers/Customer/CustomerAppointmentController.php', <<<'PHP'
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
PHP);

createFile($basePath . '/app/Http/Controllers/Customer/CustomerProfileController.php', <<<'PHP'
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $customer = Customer::where('user_id', $user->id)->first();
        return view('customer.profile.edit', compact('user', 'customer'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update(['name' => $request->name, 'phone' => $request->phone]);

        Customer::updateOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $user->email,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'address' => $request->address,
            ]
        );

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}
PHP);

echo "\n✓ All controllers generated successfully!\n\n";
