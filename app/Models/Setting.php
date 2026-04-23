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