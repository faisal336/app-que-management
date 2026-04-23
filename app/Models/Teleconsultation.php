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