<?php
/**
 * App Layer Generator: Middleware, Requests, Policies, Services, DataTables, Commands
 * Run: php stubs/generate_app_layer.php
 */

$basePath = dirname(__DIR__);

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($path, $content);
    echo "  Created: " . str_replace(dirname(__DIR__) . '/', '', $path) . "\n";
}

echo "\n=== Generating App Layer ===\n\n";

// ═══════════════════════════════════════
// MIDDLEWARE
// ═══════════════════════════════════════

createFile($basePath . '/app/Http/Middleware/RoleMiddleware.php', <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Unauthorized. Required role: ' . implode(' or ', $roles));
        }

        return $next($request);
    }
}
PHP);

createFile($basePath . '/app/Http/Middleware/BranchAccessMiddleware.php', <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BranchAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $branchId = $request->route('branch')?->id
            ?? $request->route('branch')
            ?? $request->input('branch_id');

        if ($branchId && !$user->canAccessBranch($branchId)) {
            abort(403, 'You do not have access to this branch.');
        }

        return $next($request);
    }
}
PHP);

createFile($basePath . '/app/Http/Middleware/ActiveUserMiddleware.php', <<<'PHP'
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActiveUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && !auth()->user()->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Your account has been deactivated. Please contact support.');
        }

        return $next($request);
    }
}
PHP);

// ═══════════════════════════════════════
// FORM REQUESTS
// ═══════════════════════════════════════

createFile($basePath . '/app/Http/Requests/StoreBranchRequest.php', <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $branchId = $this->route('branch')?->id;

        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:branches,slug,' . $branchId,
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'timezone' => 'required|string|timezone',
            'is_active' => 'boolean',
        ];
    }
}
PHP);

createFile($basePath . '/app/Http/Requests/StoreServiceRequest.php', <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $serviceId = $this->route('service')?->id;

        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $serviceId,
            'description' => 'nullable|string|max:1000',
            'duration' => 'required|integer|min:5|max:480',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
            'branches' => 'nullable|array',
            'branches.*' => 'exists:branches,id',
        ];
    }
}
PHP);

createFile($basePath . '/app/Http/Requests/StoreStaffRequest.php', <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $userId = $this->route('staff')?->id;

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:staff,receptionist',
            'branch_id' => 'required|exists:branches,id',
            'is_active' => 'boolean',
            'specialization' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'max_daily_appointments' => 'nullable|integer|min:1|max:100',
            'services' => 'nullable|array',
            'services.*' => 'exists:services,id',
        ];

        if (!$userId) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        return $rules;
    }
}
PHP);

createFile($basePath . '/app/Http/Requests/StoreCustomerRequest.php', <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth()->user()->role, ['super_admin', 'admin', 'receptionist']);
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')?->id;

        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:500',
            'branch_id' => 'nullable|exists:branches,id',
            'is_loyalty_member' => 'boolean',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
PHP);

createFile($basePath . '/app/Http/Requests/StoreAppointmentRequest.php', <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'staff_id' => 'nullable|exists:users,id',
            'branch_id' => 'required|exists:branches,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'notes' => 'nullable|string|max:1000',
            'source' => 'nullable|in:online,walk_in,phone',
        ];
    }
}
PHP);

createFile($basePath . '/app/Http/Requests/StorePaymentRequest.php', <<<'PHP'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(auth()->user()->role, ['super_admin', 'admin', 'receptionist', 'staff']);
    }

    public function rules(): array
    {
        return [
            'appointment_id' => 'required|exists:appointments,id',
            'payment_method' => 'required|in:cash,card,online,wallet',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
PHP);

// ═══════════════════════════════════════
// SERVICE CLASSES
// ═══════════════════════════════════════

createFile($basePath . '/app/Services/QueueManagementService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Appointment;
use App\Models\Branch;
use Carbon\Carbon;

class QueueManagementService
{
    public function addToQueue(Appointment $appointment): Queue
    {
        $nextNumber = $this->getNextQueueNumber($appointment->branch_id);

        $queue = Queue::create([
            'queue_number' => $nextNumber,
            'appointment_id' => $appointment->id,
            'customer_id' => $appointment->customer_id,
            'staff_id' => $appointment->staff_id,
            'branch_id' => $appointment->branch_id,
            'status' => 'waiting',
            'check_in_time' => now(),
            'queue_date' => now()->toDateString(),
            'estimated_wait_minutes' => $this->estimateWaitTime($appointment->branch_id),
        ]);

        return $queue;
    }

    public function addWalkIn(array $data): Queue
    {
        $nextNumber = $this->getNextQueueNumber($data['branch_id']);

        return Queue::create([
            'queue_number' => $nextNumber,
            'customer_id' => $data['customer_id'],
            'staff_id' => $data['staff_id'] ?? null,
            'branch_id' => $data['branch_id'],
            'status' => 'waiting',
            'check_in_time' => now(),
            'queue_date' => now()->toDateString(),
            'estimated_wait_minutes' => $this->estimateWaitTime($data['branch_id']),
            'notes' => $data['notes'] ?? null,
        ]);
    }

    public function callNext(string $branchId, ?string $staffId = null): ?Queue
    {
        $query = Queue::where('branch_id', $branchId)
            ->where('queue_date', now()->toDateString())
            ->where('status', 'waiting')
            ->orderBy('priority', 'desc')
            ->orderBy('queue_number');

        if ($staffId) {
            $query->where('staff_id', $staffId);
        }

        $next = $query->first();

        if ($next) {
            $next->update([
                'status' => 'serving',
                'start_service_time' => now(),
                'staff_id' => $staffId ?? $next->staff_id,
            ]);
        }

        return $next;
    }

    public function completeService(Queue $queue): void
    {
        $queue->update([
            'status' => 'completed',
            'end_service_time' => now(),
        ]);

        if ($queue->appointment) {
            $queue->appointment->update(['status' => 'completed']);
        }
    }

    public function skipCustomer(Queue $queue): void
    {
        $queue->update(['status' => 'skipped']);
    }

    public function cancelQueue(Queue $queue): void
    {
        $queue->update(['status' => 'cancelled']);
    }

    public function getNextQueueNumber(string $branchId): int
    {
        $lastNumber = Queue::where('branch_id', $branchId)
            ->where('queue_date', now()->toDateString())
            ->max('queue_number');

        return ($lastNumber ?? 0) + 1;
    }

    public function estimateWaitTime(string $branchId): int
    {
        $waitingCount = Queue::where('branch_id', $branchId)
            ->where('queue_date', now()->toDateString())
            ->where('status', 'waiting')
            ->count();

        $avgServiceTime = 15; // Default average service time in minutes
        return $waitingCount * $avgServiceTime;
    }

    public function getBranchQueueStats(string $branchId): array
    {
        $today = now()->toDateString();

        return [
            'waiting' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'waiting')->count(),
            'serving' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'serving')->count(),
            'completed' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'completed')->count(),
            'skipped' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->where('status', 'skipped')->count(),
            'total' => Queue::where('branch_id', $branchId)->where('queue_date', $today)->count(),
        ];
    }

    public function resetDailyQueues(): int
    {
        $yesterday = now()->subDay()->toDateString();

        return Queue::where('queue_date', '<=', $yesterday)
            ->where('status', 'waiting')
            ->update(['status' => 'cancelled']);
    }
}
PHP);

createFile($basePath . '/app/Services/AppointmentService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AppointmentService
{
    public function __construct(
        private QueueManagementService $queueService,
        private ReminderService $reminderService,
    ) {}

    public function createAppointment(array $data): Appointment
    {
        $services = Service::whereIn('id', $data['services'])->get();
        $totalDuration = $services->sum('duration');
        $totalAmount = $services->sum('price');

        $startTime = Carbon::parse($data['start_time']);
        $endTime = $startTime->copy()->addMinutes($totalDuration);

        $appointment = Appointment::create([
            'customer_id' => $data['customer_id'],
            'staff_id' => $data['staff_id'] ?? null,
            'branch_id' => $data['branch_id'],
            'appointment_date' => $data['appointment_date'],
            'start_time' => $startTime->format('H:i'),
            'end_time' => $endTime->format('H:i'),
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'source' => $data['source'] ?? 'online',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($services as $service) {
            $appointment->services()->attach($service->id, [
                'id' => \Illuminate\Support\Str::uuid(),
                'price' => $service->price,
                'duration' => $service->duration,
            ]);
        }

        // Book time slots
        if ($appointment->staff_id) {
            $this->bookTimeSlots($appointment);
        }

        // Schedule reminders
        $this->reminderService->scheduleAppointmentReminders($appointment);

        return $appointment;
    }

    public function updateStatus(Appointment $appointment, string $status): Appointment
    {
        $appointment->update(['status' => $status]);

        if ($status === 'confirmed') {
            $this->queueService->addToQueue($appointment);
        }

        if ($status === 'cancelled') {
            $this->releaseTimeSlots($appointment);
            $appointment->reminders()->where('status', 'pending')->update(['status' => 'cancelled']);
        }

        return $appointment;
    }

    public function getAvailableSlots(string $branchId, string $staffId, string $date, int $duration): Collection
    {
        return TimeSlot::where('branch_id', $branchId)
            ->where('user_id', $staffId)
            ->where('slot_date', $date)
            ->where('is_available', true)
            ->where('is_booked', false)
            ->orderBy('start_time')
            ->get();
    }

    private function bookTimeSlots(Appointment $appointment): void
    {
        TimeSlot::where('branch_id', $appointment->branch_id)
            ->where('user_id', $appointment->staff_id)
            ->where('slot_date', $appointment->appointment_date)
            ->where('start_time', '>=', $appointment->start_time)
            ->where('end_time', '<=', $appointment->end_time)
            ->update([
                'is_booked' => true,
                'appointment_id' => $appointment->id,
            ]);
    }

    private function releaseTimeSlots(Appointment $appointment): void
    {
        TimeSlot::where('appointment_id', $appointment->id)
            ->update([
                'is_booked' => false,
                'is_available' => true,
                'appointment_id' => null,
            ]);
    }
}
PHP);

createFile($basePath . '/app/Services/ReminderService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReminderService
{
    public function scheduleAppointmentReminders(Appointment $appointment): void
    {
        $appointmentDateTime = Carbon::parse(
            $appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->start_time
        );

        // 24-hour reminder
        if ($appointmentDateTime->copy()->subDay()->isFuture()) {
            Reminder::create([
                'appointment_id' => $appointment->id,
                'customer_id' => $appointment->customer_id,
                'type' => 'sms',
                'status' => 'pending',
                'scheduled_at' => $appointmentDateTime->copy()->subDay(),
                'message' => "Reminder: You have an appointment tomorrow at {$appointment->start_time}. Ref: {$appointment->appointment_number}",
            ]);
        }

        // 1-hour reminder
        if ($appointmentDateTime->copy()->subHour()->isFuture()) {
            Reminder::create([
                'appointment_id' => $appointment->id,
                'customer_id' => $appointment->customer_id,
                'type' => 'whatsapp',
                'status' => 'pending',
                'scheduled_at' => $appointmentDateTime->copy()->subHour(),
                'message' => "Your appointment is in 1 hour at {$appointment->start_time}. Ref: {$appointment->appointment_number}",
            ]);
        }
    }

    public function sendPendingReminders(): int
    {
        $reminders = Reminder::due()->with(['appointment', 'customer'])->get();
        $sent = 0;

        foreach ($reminders as $reminder) {
            try {
                $this->dispatchReminder($reminder);
                $reminder->update(['status' => 'sent', 'sent_at' => now()]);
                $sent++;
            } catch (\Exception $e) {
                $reminder->update(['status' => 'failed']);
                Log::error("Failed to send reminder {$reminder->id}: {$e->getMessage()}");
            }
        }

        return $sent;
    }

    private function dispatchReminder(Reminder $reminder): void
    {
        // Dispatch based on type - extend with actual SMS/WhatsApp providers
        match ($reminder->type) {
            'sms' => $this->sendSms($reminder),
            'whatsapp' => $this->sendWhatsApp($reminder),
            'email' => $this->sendEmail($reminder),
        };
    }

    private function sendSms(Reminder $reminder): void
    {
        // Integration point for SMS providers (Twilio, Vonage, etc.)
        Log::info("SMS Reminder sent to {$reminder->customer->phone}: {$reminder->message}");
    }

    private function sendWhatsApp(Reminder $reminder): void
    {
        // Integration point for WhatsApp Business API
        Log::info("WhatsApp Reminder sent to {$reminder->customer->phone}: {$reminder->message}");
    }

    private function sendEmail(Reminder $reminder): void
    {
        // Integration point for email
        Log::info("Email Reminder sent to {$reminder->customer->email}: {$reminder->message}");
    }
}
PHP);

createFile($basePath . '/app/Services/PaymentService.php', <<<'PHP'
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
PHP);

createFile($basePath . '/app/Services/LoyaltyService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Customer;

class LoyaltyService
{
    private int $pointsPerDollar = 1;
    private int $pointsForRedemption = 100;
    private float $redemptionValue = 5.00;

    public function awardPointsForPayment(Payment $payment): void
    {
        $customer = $payment->customer;

        if (!$customer->is_loyalty_member) return;

        $points = (int) floor($payment->total_amount * $this->pointsPerDollar);

        if ($points > 0) {
            $customer->addLoyaltyPoints(
                $points,
                "Points earned from payment {$payment->invoice_number}",
                Payment::class,
                $payment->id
            );
        }
    }

    public function redeemPoints(Customer $customer, int $points): float
    {
        if ($points < $this->pointsForRedemption) {
            throw new \InvalidArgumentException("Minimum {$this->pointsForRedemption} points required for redemption.");
        }

        $discount = floor($points / $this->pointsForRedemption) * $this->redemptionValue;

        $customer->redeemLoyaltyPoints($points, "Redeemed {$points} points for \${$discount} discount");

        return $discount;
    }

    public function getCustomerTier(Customer $customer): string
    {
        return match (true) {
            $customer->loyalty_points >= 1000 => 'Platinum',
            $customer->loyalty_points >= 500 => 'Gold',
            $customer->loyalty_points >= 100 => 'Silver',
            default => 'Bronze',
        };
    }
}
PHP);

createFile($basePath . '/app/Services/ReportService.php', <<<'PHP'
<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getDashboardStats(?string $branchId = null): array
    {
        $today = now()->toDateString();
        $thisMonth = now()->startOfMonth()->toDateString();

        $appointmentQuery = Appointment::query();
        $paymentQuery = Payment::query();
        $queueQuery = Queue::query();
        $customerQuery = Customer::query();

        if ($branchId) {
            $appointmentQuery->where('branch_id', $branchId);
            $paymentQuery->where('branch_id', $branchId);
            $queueQuery->where('branch_id', $branchId);
            $customerQuery->where('branch_id', $branchId);
        }

        return [
            'today_appointments' => (clone $appointmentQuery)->where('appointment_date', $today)->count(),
            'pending_appointments' => (clone $appointmentQuery)->where('status', 'pending')->count(),
            'monthly_revenue' => (clone $paymentQuery)->where('payment_status', 'paid')
                ->where('paid_at', '>=', $thisMonth)->sum('total_amount'),
            'today_revenue' => (clone $paymentQuery)->where('payment_status', 'paid')
                ->whereDate('paid_at', $today)->sum('total_amount'),
            'total_customers' => (clone $customerQuery)->count(),
            'new_customers_this_month' => (clone $customerQuery)->where('created_at', '>=', $thisMonth)->count(),
            'queue_waiting' => (clone $queueQuery)->where('queue_date', $today)->where('status', 'waiting')->count(),
            'queue_serving' => (clone $queueQuery)->where('queue_date', $today)->where('status', 'serving')->count(),
        ];
    }

    public function getRevenueChart(?string $branchId = null, int $months = 6): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $query = Payment::where('payment_status', 'paid')
                ->whereYear('paid_at', $date->year)
                ->whereMonth('paid_at', $date->month);

            if ($branchId) $query->where('branch_id', $branchId);

            $data[] = [
                'month' => $date->format('M Y'),
                'revenue' => (float) $query->sum('total_amount'),
            ];
        }
        return $data;
    }

    public function getAppointmentsByStatus(?string $branchId = null): array
    {
        $query = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status');

        if ($branchId) $query->where('branch_id', $branchId);

        return $query->pluck('count', 'status')->toArray();
    }

    public function getTopServices(?string $branchId = null, int $limit = 5): array
    {
        $query = DB::table('appointment_service')
            ->join('services', 'services.id', '=', 'appointment_service.service_id')
            ->join('appointments', 'appointments.id', '=', 'appointment_service.appointment_id')
            ->select('services.name', DB::raw('COUNT(*) as bookings'), DB::raw('SUM(appointment_service.price) as revenue'))
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('bookings')
            ->limit($limit);

        if ($branchId) $query->where('appointments.branch_id', $branchId);

        return $query->get()->toArray();
    }
}
PHP);

// ═══════════════════════════════════════
// DATATABLES
// ═══════════════════════════════════════

createFile($basePath . '/app/DataTables/AppointmentDataTable.php', <<<'PHP'
<?php

namespace App\DataTables;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class AppointmentDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn($row) => $row->customer?->name ?? 'N/A')
            ->addColumn('staff_name', fn($row) => $row->staff?->name ?? 'Unassigned')
            ->addColumn('service_names', fn($row) => $row->services->pluck('name')->implode(', '))
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('date_time', fn($row) => $row->appointment_date->format('M d, Y') . ' ' . $row->start_time)
            ->addColumn('status_badge', fn($row) => '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->status) . '</span>')
            ->addColumn('payment_status', function ($row) {
                $payment = $row->payment;
                if (!$payment) return '<span class="badge bg-secondary">No Payment</span>';
                return '<span class="badge bg-' . $payment->status_badge . '">' . ucfirst($payment->payment_status) . '</span>';
            })
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.appointments.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.appointments.edit', $row) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-danger btn-delete" data-url="' . route('admin.appointments.destroy', $row) . '"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['status_badge', 'payment_status', 'action'])
            ->filterColumn('customer_name', function ($query, $keyword) {
                $query->whereHas('customer', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->filterColumn('staff_name', function ($query, $keyword) {
                $query->whereHas('staff', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            });
    }

    public function query(Appointment $model): Builder
    {
        $query = $model->newQuery()->with(['customer', 'staff', 'branch', 'services', 'payment']);

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($staffId = request('staff_id')) {
            $query->where('staff_id', $staffId);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($dateFrom = request('date_from')) {
            $query->where('appointment_date', '>=', $dateFrom);
        }
        if ($dateTo = request('date_to')) {
            $query->where('appointment_date', '<=', $dateTo);
        }

        // Branch restriction for non-super-admin
        if (auth()->check() && !auth()->user()->isSuperAdmin() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('appointments-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(5, 'desc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('print')->text('<i class="bi bi-printer"></i> Print'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters([
                'responsive' => true,
                'autoWidth' => false,
                'lengthMenu' => [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('appointment_number')->title('ID'),
            Column::make('customer_name')->title('Customer')->orderable(false),
            Column::make('staff_name')->title('Staff')->orderable(false),
            Column::make('service_names')->title('Services')->orderable(false),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('date_time')->title('Date/Time'),
            Column::make('status_badge')->title('Status'),
            Column::make('payment_status')->title('Payment'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Appointments_' . date('YmdHis');
    }
}
PHP);

createFile($basePath . '/app/DataTables/StaffDataTable.php', <<<'PHP'
<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class StaffDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('services_list', fn($row) => $row->staffServices->pluck('name')->implode(', ') ?: 'None')
            ->addColumn('total_appointments', fn($row) => $row->appointments_count ?? 0)
            ->addColumn('status_badge', fn($row) => $row->is_active
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-danger">Inactive</span>')
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.staff.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.staff.edit', $row) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-danger btn-delete" data-url="' . route('admin.staff.destroy', $row) . '"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['status_badge', 'action']);
    }

    public function query(User $model): Builder
    {
        $query = $model->newQuery()
            ->whereIn('role', ['staff', 'receptionist'])
            ->with(['branch', 'staffServices'])
            ->withCount('appointments');

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($role = request('role')) {
            $query->where('role', $role);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('staff-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0, 'asc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('name')->title('Name'),
            Column::make('email')->title('Email'),
            Column::make('role')->title('Role'),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('services_list')->title('Services')->orderable(false),
            Column::make('total_appointments')->title('Appointments'),
            Column::make('status_badge')->title('Status'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Staff_' . date('YmdHis');
    }
}
PHP);

createFile($basePath . '/app/DataTables/CustomerDataTable.php', <<<'PHP'
<?php

namespace App\DataTables;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class CustomerDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('total_appointments', fn($row) => $row->appointments_count ?? 0)
            ->addColumn('loyalty_badge', function ($row) {
                if (!$row->is_loyalty_member) return '<span class="badge bg-secondary">Non-member</span>';
                return '<span class="badge bg-warning text-dark">' . $row->loyalty_points . ' pts</span>';
            })
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.customers.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.customers.edit', $row) . '" class="btn btn-primary"><i class="bi bi-pencil"></i></a>
                    <button class="btn btn-danger btn-delete" data-url="' . route('admin.customers.destroy', $row) . '"><i class="bi bi-trash"></i></button>
                </div>';
            })
            ->rawColumns(['loyalty_badge', 'action']);
    }

    public function query(Customer $model): Builder
    {
        $query = $model->newQuery()->with('branch')->withCount('appointments');

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if (request('loyalty') === 'yes') {
            $query->where('is_loyalty_member', true);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('customers-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0, 'asc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('name')->title('Name'),
            Column::make('phone')->title('Phone'),
            Column::make('email')->title('Email'),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('loyalty_badge')->title('Loyalty Points'),
            Column::make('total_appointments')->title('Appointments'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Customers_' . date('YmdHis');
    }
}
PHP);

createFile($basePath . '/app/DataTables/PaymentDataTable.php', <<<'PHP'
<?php

namespace App\DataTables;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class PaymentDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn($row) => $row->customer?->name ?? 'N/A')
            ->addColumn('staff_name', fn($row) => $row->staff?->name ?? 'N/A')
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('service_names', function ($row) {
                return $row->appointment?->services?->pluck('name')->implode(', ') ?? 'N/A';
            })
            ->addColumn('formatted_amount', fn($row) => '$' . number_format($row->total_amount, 2))
            ->addColumn('status_badge', fn($row) => '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->payment_status) . '</span>')
            ->addColumn('payment_date', fn($row) => $row->paid_at?->format('M d, Y H:i') ?? 'Unpaid')
            ->addColumn('action', function ($row) {
                return '<div class="btn-group btn-group-sm">
                    <a href="' . route('admin.payments.show', $row) . '" class="btn btn-info"><i class="bi bi-eye"></i></a>
                    <a href="' . route('admin.payments.invoice', $row) . '" class="btn btn-warning"><i class="bi bi-receipt"></i></a>
                </div>';
            })
            ->rawColumns(['status_badge', 'action']);
    }

    public function query(Payment $model): Builder
    {
        $query = $model->newQuery()->with(['customer', 'staff', 'branch', 'appointment.services']);

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($staffId = request('staff_id')) {
            $query->where('staff_id', $staffId);
        }
        if ($status = request('payment_status')) {
            $query->where('payment_status', $status);
        }
        if ($dateFrom = request('date_from')) {
            $query->whereDate('paid_at', '>=', $dateFrom);
        }
        if ($dateTo = request('date_to')) {
            $query->whereDate('paid_at', '<=', $dateTo);
        }

        if (auth()->check() && !auth()->user()->isSuperAdmin() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('payments-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(6, 'desc')
            ->buttons([
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('pdf')->text('<i class="bi bi-file-earmark-pdf"></i> PDF'),
                Button::make('print')->text('<i class="bi bi-printer"></i> Print'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('invoice_number')->title('Invoice ID'),
            Column::make('customer_name')->title('Customer')->orderable(false),
            Column::make('service_names')->title('Service')->orderable(false),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('staff_name')->title('Staff')->orderable(false),
            Column::make('formatted_amount')->title('Amount'),
            Column::make('status_badge')->title('Status'),
            Column::make('payment_date')->title('Payment Date'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(100),
        ];
    }

    protected function filename(): string
    {
        return 'Payments_' . date('YmdHis');
    }
}
PHP);

createFile($basePath . '/app/DataTables/QueueDataTable.php', <<<'PHP'
<?php

namespace App\DataTables;

use App\Models\Queue;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Services\DataTable;

class QueueDataTable extends DataTable
{
    public function dataTable(Builder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('customer_name', fn($row) => $row->customer?->name ?? 'N/A')
            ->addColumn('staff_name', fn($row) => $row->staff?->name ?? 'Unassigned')
            ->addColumn('branch_name', fn($row) => $row->branch?->name ?? 'N/A')
            ->addColumn('status_badge', fn($row) => '<span class="badge bg-' . $row->status_badge . '">' . ucfirst($row->status) . '</span>')
            ->addColumn('appointment_time', fn($row) => $row->appointment ? $row->appointment->start_time : 'Walk-in')
            ->addColumn('wait_time', fn($row) => $row->wait_time)
            ->addColumn('action', function ($row) {
                $buttons = '<div class="btn-group btn-group-sm">';
                if ($row->status === 'waiting') {
                    $buttons .= '<button class="btn btn-success btn-queue-action" data-action="serve" data-id="' . $row->id . '"><i class="bi bi-play-fill"></i></button>';
                    $buttons .= '<button class="btn btn-warning btn-queue-action" data-action="skip" data-id="' . $row->id . '"><i class="bi bi-skip-forward"></i></button>';
                }
                if ($row->status === 'serving') {
                    $buttons .= '<button class="btn btn-success btn-queue-action" data-action="complete" data-id="' . $row->id . '"><i class="bi bi-check-lg"></i></button>';
                }
                $buttons .= '<button class="btn btn-danger btn-queue-action" data-action="cancel" data-id="' . $row->id . '"><i class="bi bi-x-lg"></i></button>';
                $buttons .= '</div>';
                return $buttons;
            })
            ->rawColumns(['status_badge', 'action']);
    }

    public function query(Queue $model): Builder
    {
        $query = $model->newQuery()
            ->with(['customer', 'staff', 'branch', 'appointment'])
            ->where('queue_date', now()->toDateString());

        if ($branchId = request('branch_id')) {
            $query->where('branch_id', $branchId);
        }
        if ($staffId = request('staff_id')) {
            $query->where('staff_id', $staffId);
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        if (auth()->check() && !auth()->user()->isSuperAdmin() && auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        return $query->orderBy('queue_number');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('queue-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(0, 'asc')
            ->buttons([
                Button::make('csv')->text('<i class="bi bi-filetype-csv"></i> CSV'),
                Button::make('excel')->text('<i class="bi bi-file-earmark-excel"></i> Excel'),
                Button::make('colvis')->text('<i class="bi bi-columns-gap"></i> Columns'),
            ])
            ->parameters(['responsive' => true, 'autoWidth' => false]);
    }

    protected function getColumns(): array
    {
        return [
            Column::make('queue_number')->title('#'),
            Column::make('customer_name')->title('Customer')->orderable(false),
            Column::make('staff_name')->title('Staff')->orderable(false),
            Column::make('branch_name')->title('Branch')->orderable(false),
            Column::make('status_badge')->title('Status'),
            Column::make('appointment_time')->title('Appt. Time'),
            Column::make('wait_time')->title('Wait Time'),
            Column::computed('action')->title('Actions')->exportable(false)->printable(false)->width(140),
        ];
    }

    protected function filename(): string
    {
        return 'Queue_' . date('YmdHis');
    }
}
PHP);

// ═══════════════════════════════════════
// ARTISAN COMMANDS
// ═══════════════════════════════════════

createFile($basePath . '/app/Console/Commands/SendDailyReminders.php', <<<'PHP'
<?php

namespace App\Console\Commands;

use App\Services\ReminderService;
use Illuminate\Console\Command;

class SendDailyReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Send pending appointment reminders (SMS, WhatsApp, Email)';

    public function handle(ReminderService $reminderService): int
    {
        $this->info('Sending pending reminders...');

        $sent = $reminderService->sendPendingReminders();

        $this->info("Done! {$sent} reminders sent.");

        return self::SUCCESS;
    }
}
PHP);

createFile($basePath . '/app/Console/Commands/ResetDailyQueues.php', <<<'PHP'
<?php

namespace App\Console\Commands;

use App\Services\QueueManagementService;
use Illuminate\Console\Command;

class ResetDailyQueues extends Command
{
    protected $signature = 'queue:reset-daily';
    protected $description = 'Cancel leftover waiting queue entries from previous days';

    public function handle(QueueManagementService $queueService): int
    {
        $this->info('Resetting daily queues...');

        $cancelled = $queueService->resetDailyQueues();

        $this->info("Done! {$cancelled} stale queue entries cancelled.");

        return self::SUCCESS;
    }
}
PHP);

createFile($basePath . '/app/Console/Commands/GenerateTimeSlots.php', <<<'PHP'
<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\User;
use App\Models\WorkingHour;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateTimeSlots extends Command
{
    protected $signature = 'slots:generate {--days=7 : Number of days ahead to generate}';
    protected $description = 'Generate available time slots for staff based on working hours';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $this->info("Generating time slots for the next {$days} days...");

        $slotDuration = 30; // minutes
        $created = 0;

        $branches = Branch::active()->get();

        foreach ($branches as $branch) {
            $staffMembers = User::where('branch_id', $branch->id)->staff()->active()->get();

            foreach ($staffMembers as $staff) {
                for ($d = 0; $d < $days; $d++) {
                    $date = now()->addDays($d);
                    $dayOfWeek = $date->dayOfWeek;

                    $workingHour = WorkingHour::where('branch_id', $branch->id)
                        ->where(function ($q) use ($staff) {
                            $q->where('user_id', $staff->id)->orWhereNull('user_id');
                        })
                        ->where('day_of_week', $dayOfWeek)
                        ->where('is_off', false)
                        ->orderByRaw('user_id IS NULL')
                        ->first();

                    if (!$workingHour) continue;

                    $start = Carbon::parse($date->format('Y-m-d') . ' ' . $workingHour->open_time);
                    $end = Carbon::parse($date->format('Y-m-d') . ' ' . $workingHour->close_time);

                    while ($start->copy()->addMinutes($slotDuration)->lte($end)) {
                        $slotEnd = $start->copy()->addMinutes($slotDuration);

                        $exists = TimeSlot::where('branch_id', $branch->id)
                            ->where('user_id', $staff->id)
                            ->where('slot_date', $date->toDateString())
                            ->where('start_time', $start->format('H:i:s'))
                            ->exists();

                        if (!$exists) {
                            TimeSlot::create([
                                'branch_id' => $branch->id,
                                'user_id' => $staff->id,
                                'slot_date' => $date->toDateString(),
                                'start_time' => $start->format('H:i:s'),
                                'end_time' => $slotEnd->format('H:i:s'),
                                'is_available' => true,
                                'is_booked' => false,
                            ]);
                            $created++;
                        }

                        $start->addMinutes($slotDuration);
                    }
                }
            }
        }

        $this->info("Done! {$created} time slots created.");
        return self::SUCCESS;
    }
}
PHP);

// ═══════════════════════════════════════
// POLICIES
// ═══════════════════════════════════════

createFile($basePath . '/app/Policies/AppointmentPolicy.php', <<<'PHP'
<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->isSuperAdmin()) return true;
        if ($user->isCustomer()) {
            return $appointment->customer?->user_id === $user->id;
        }
        return $user->canAccessBranch($appointment->branch_id);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->isSuperAdmin()) return true;
        return $user->canAccessBranch($appointment->branch_id);
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }
}
PHP);

createFile($basePath . '/app/Policies/BranchPolicy.php', <<<'PHP'
<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;

class BranchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Branch $branch): bool
    {
        return $user->isSuperAdmin() || $user->branch_id === $branch->id;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, Branch $branch): bool
    {
        return $user->isSuperAdmin();
    }

    public function delete(User $user, Branch $branch): bool
    {
        return $user->isSuperAdmin();
    }
}
PHP);

echo "\n✓ All app layer files generated successfully!\n\n";
