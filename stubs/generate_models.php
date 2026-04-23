<?php
/**
 * Model Generator for Appointment & Queue Management System
 * Run: php stubs/generate_models.php
 */

$basePath = dirname(__DIR__);

function createFile($path, $content) {
    $dir = dirname($path);
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    file_put_contents($path, $content);
    echo "  Created: " . str_replace(dirname(__DIR__) . '/', '', $path) . "\n";
}

echo "\n=== Generating Models ===\n\n";

// ─── Traits: HasUuid ───
createFile($basePath . '/app/Traits/HasUuid.php', <<<'PHP'
<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasUuid
{
    public function getIncrementing(): bool
    {
        return false;
    }

    public function getKeyType(): string
    {
        return 'string';
    }

    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
PHP);

// ─── Traits: Filterable ───
createFile($basePath . '/app/Traits/Filterable.php', <<<'PHP'
<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        foreach ($filters as $key => $value) {
            if (is_null($value) || $value === '') continue;

            if (method_exists($this, 'scope' . ucfirst($key))) {
                $query->{$key}($value);
            } else {
                $query->where($key, $value);
            }
        }

        return $query;
    }
}
PHP);

// ─── User Model (replace default) ───
createFile($basePath . '/app/Models/User.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuid, HasRoles, Filterable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'branch_id',
        'phone', 'avatar', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ── Relationships ──
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function staffServices(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'staff_service')
                    ->withTimestamps();
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'staff_id');
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class, 'staff_id');
    }

    public function workingHours(): HasMany
    {
        return $this->hasMany(WorkingHour::class);
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    // ── Scopes ──
    public function scopeStaff($query)
    {
        return $query->where('role', 'staff');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    // ── Helpers ──
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isReceptionist(): bool
    {
        return $this->role === 'receptionist';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function canAccessBranch($branchId): bool
    {
        if ($this->isSuperAdmin()) return true;
        return $this->branch_id === $branchId;
    }
}
PHP);

// ─── Branch Model ───
createFile($basePath . '/app/Models/Branch.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Branch extends Model
{
    use HasFactory, HasUuid, Filterable;

    protected $fillable = [
        'name', 'slug', 'address', 'city', 'state', 'zip_code',
        'country', 'phone', 'email', 'opening_time', 'closing_time',
        'timezone', 'is_active', 'logo', 'settings',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'settings' => 'array',
            'opening_time' => 'datetime:H:i',
            'closing_time' => 'datetime:H:i',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($branch) {
            if (empty($branch->slug)) {
                $branch->slug = Str::slug($branch->name);
            }
        });
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'staff');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'branch_service')
                    ->withPivot('custom_price', 'is_available')
                    ->withTimestamps();
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function workingHours(): HasMany
    {
        return $this->hasMany(WorkingHour::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
PHP);

// ─── Service Model ───
createFile($basePath . '/app/Models/Service.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory, HasUuid, Filterable;

    protected $fillable = [
        'name', 'slug', 'description', 'duration', 'price',
        'category', 'is_active', 'image', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'duration' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }

    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class, 'branch_service')
                    ->withPivot('custom_price', 'is_available')
                    ->withTimestamps();
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'staff_service')
                    ->withTimestamps();
    }

    public function appointments(): BelongsToMany
    {
        return $this->belongsToMany(Appointment::class, 'appointment_service')
                    ->withPivot('price', 'duration')
                    ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours = intdiv($this->duration, 60);
        $mins = $this->duration % 60;
        return $hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m";
    }
}
PHP);

// ─── StaffProfile Model ───
createFile($basePath . '/app/Models/StaffProfile.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffProfile extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'user_id', 'specialization', 'bio', 'experience_years',
        'rating', 'max_daily_appointments',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:2',
            'experience_years' => 'integer',
            'max_daily_appointments' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
PHP);

// ─── Customer Model ───
createFile($basePath . '/app/Models/Customer.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory, HasUuid, Filterable;

    protected $fillable = [
        'user_id', 'name', 'phone', 'email', 'date_of_birth',
        'gender', 'address', 'loyalty_points', 'is_loyalty_member',
        'notes', 'branch_id',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'loyalty_points' => 'integer',
            'is_loyalty_member' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function queues(): HasMany
    {
        return $this->hasMany(Queue::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function loyaltyTransactions(): HasMany
    {
        return $this->hasMany(LoyaltyTransaction::class);
    }

    public function scopeLoyaltyMembers($query)
    {
        return $query->where('is_loyalty_member', true);
    }

    public function addLoyaltyPoints(int $points, string $description = '', ?string $referenceType = null, ?string $referenceId = null): void
    {
        $this->loyaltyTransactions()->create([
            'points' => $points,
            'type' => 'earned',
            'description' => $description,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
        $this->increment('loyalty_points', $points);
    }

    public function redeemLoyaltyPoints(int $points, string $description = ''): bool
    {
        if ($this->loyalty_points < $points) return false;

        $this->loyaltyTransactions()->create([
            'points' => -$points,
            'type' => 'redeemed',
            'description' => $description,
        ]);
        $this->decrement('loyalty_points', $points);
        return true;
    }
}
PHP);

// ─── Appointment Model ───
createFile($basePath . '/app/Models/Appointment.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    use HasFactory, HasUuid, Filterable;

    protected $fillable = [
        'appointment_number', 'customer_id', 'staff_id', 'branch_id',
        'appointment_date', 'start_time', 'end_time', 'status',
        'notes', 'total_amount', 'source',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($appointment) {
            if (empty($appointment->appointment_number)) {
                $appointment->appointment_number = 'APT-' . strtoupper(substr(md5(uniqid()), 0, 8));
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'appointment_service')
                    ->withPivot('price', 'duration')
                    ->withTimestamps();
    }

    public function queue(): HasOne
    {
        return $this->hasOne(Queue::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function teleconsultation(): HasOne
    {
        return $this->hasOne(Teleconsultation::class);
    }

    // ── Scopes ──
    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->toDateString())
                     ->whereIn('status', ['pending', 'confirmed']);
    }

    public function scopeToday($query)
    {
        return $query->where('appointment_date', now()->toDateString());
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByStaff($query, $staffId)
    {
        return $query->where('staff_id', $staffId);
    }

    public function scopeBetweenDates($query, $from, $to)
    {
        return $query->whereBetween('appointment_date', [$from, $to]);
    }

    public function getFormattedDateTimeAttribute(): string
    {
        return $this->appointment_date->format('M d, Y') . ' ' . $this->start_time;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'confirmed' => 'info',
            'in_progress' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            'no_show' => 'secondary',
            default => 'light',
        };
    }
}
PHP);

// ─── Queue Model ───
createFile($basePath . '/app/Models/Queue.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    use HasFactory, HasUuid, Filterable;

    protected $fillable = [
        'queue_number', 'appointment_id', 'customer_id', 'staff_id',
        'branch_id', 'status', 'priority', 'check_in_time',
        'start_service_time', 'end_service_time', 'estimated_wait_minutes',
        'notes', 'queue_date',
    ];

    protected function casts(): array
    {
        return [
            'queue_date' => 'date',
            'check_in_time' => 'datetime',
            'start_service_time' => 'datetime',
            'end_service_time' => 'datetime',
            'queue_number' => 'integer',
            'priority' => 'integer',
            'estimated_wait_minutes' => 'integer',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function scopeToday($query)
    {
        return $query->where('queue_date', now()->toDateString());
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeServing($query)
    {
        return $query->where('status', 'serving');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'waiting' => 'warning',
            'serving' => 'primary',
            'completed' => 'success',
            'skipped' => 'secondary',
            'cancelled' => 'danger',
            default => 'light',
        };
    }

    public function getWaitTimeAttribute(): string
    {
        if ($this->start_service_time) {
            $diff = $this->check_in_time->diffInMinutes($this->start_service_time);
        } else {
            $diff = $this->check_in_time->diffInMinutes(now());
        }
        return $diff . ' min';
    }
}
PHP);

// ─── Payment Model ───
createFile($basePath . '/app/Models/Payment.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    use HasFactory, HasUuid, Filterable;

    protected $fillable = [
        'invoice_number', 'appointment_id', 'customer_id', 'branch_id',
        'staff_id', 'amount', 'tax_amount', 'discount_amount',
        'total_amount', 'payment_method', 'payment_status', 'paid_at', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($payment) {
            if (empty($payment->invoice_number)) {
                $payment->invoice_number = 'INV-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
            }
        });
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->payment_status) {
            'pending' => 'warning',
            'paid' => 'success',
            'failed' => 'danger',
            'refunded' => 'info',
            'partial' => 'secondary',
            default => 'light',
        };
    }
}
PHP);

// ─── Invoice Model ───
createFile($basePath . '/app/Models/Invoice.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'invoice_number', 'payment_id', 'customer_id', 'branch_id',
        'subtotal', 'tax', 'discount', 'total', 'status',
        'due_date', 'paid_date', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'due_date' => 'date',
            'paid_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = 'INVOICE-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
            }
        });
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
PHP);

// ─── LoyaltyTransaction Model ───
createFile($basePath . '/app/Models/LoyaltyTransaction.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LoyaltyTransaction extends Model
{
    use HasUuid;

    protected $fillable = [
        'customer_id', 'points', 'type', 'description',
        'reference_type', 'reference_id',
    ];

    protected function casts(): array
    {
        return ['points' => 'integer'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
PHP);

// ─── Reminder Model ───
createFile($basePath . '/app/Models/Reminder.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    use HasUuid;

    protected $fillable = [
        'appointment_id', 'customer_id', 'type', 'status',
        'scheduled_at', 'sent_at', 'message',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDue($query)
    {
        return $query->where('status', 'pending')
                     ->where('scheduled_at', '<=', now());
    }
}
PHP);

// ─── Teleconsultation Model ───
createFile($basePath . '/app/Models/Teleconsultation.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teleconsultation extends Model
{
    use HasUuid;

    protected $fillable = [
        'appointment_id', 'meeting_url', 'meeting_id', 'provider',
        'status', 'started_at', 'ended_at', 'duration_minutes',
        'notes', 'recording_url',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
PHP);

// ─── WorkingHour Model ───
createFile($basePath . '/app/Models/WorkingHour.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkingHour extends Model
{
    use HasUuid;

    protected $fillable = [
        'branch_id', 'user_id', 'day_of_week',
        'open_time', 'close_time', 'is_off',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_off' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDayNameAttribute(): string
    {
        return ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$this->day_of_week] ?? '';
    }
}
PHP);

// ─── TimeSlot Model ───
createFile($basePath . '/app/Models/TimeSlot.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeSlot extends Model
{
    use HasUuid;

    protected $fillable = [
        'branch_id', 'user_id', 'slot_date', 'start_time',
        'end_time', 'is_available', 'is_booked', 'appointment_id',
    ];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'is_available' => 'boolean',
            'is_booked' => 'boolean',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('is_booked', false);
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('slot_date', $date);
    }
}
PHP);

// ─── Setting Model ───
createFile($basePath . '/app/Models/Setting.php', <<<'PHP'
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    use HasUuid;

    protected $fillable = ['branch_id', 'group', 'key', 'value'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public static function getValue(string $key, string $group = 'general', ?string $branchId = null, $default = null)
    {
        $query = static::where('key', $key)->where('group', $group);
        if ($branchId) {
            $query->where('branch_id', $branchId);
        } else {
            $query->whereNull('branch_id');
        }
        return $query->value('value') ?? $default;
    }

    public static function setValue(string $key, $value, string $group = 'general', ?string $branchId = null): void
    {
        static::updateOrCreate(
            ['key' => $key, 'group' => $group, 'branch_id' => $branchId],
            ['value' => $value]
        );
    }
}
PHP);

echo "\n✓ All models generated successfully!\n\n";
