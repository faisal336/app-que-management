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