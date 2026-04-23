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