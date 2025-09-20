<?php

namespace App\Domains\TagManagement\Filters;

use App\Core\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

class SearchFilter implements FilterInterface
{
    public function apply(Builder $query, $value): Builder
    {
        if (empty($value)) {
            return $query;
        }

        return $query->where(function ($q) use ($value) {
            $q->where('name', 'LIKE', "%{$value}%")
                ->orWhere('color', 'LIKE', "%{$value}%");
        });
    }
}
