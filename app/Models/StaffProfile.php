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