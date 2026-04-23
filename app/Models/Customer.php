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