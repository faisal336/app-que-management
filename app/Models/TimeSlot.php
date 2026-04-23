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