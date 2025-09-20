<?php

namespace App\Domains\TaskManagement\Filters;

use App\Core\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

class TagsFilter implements FilterInterface
{
    public function apply(Builder $query, $value): Builder
    {
        if (is_array($value) && ! empty($value)) {
            return $query->whereHas('tags', function ($q) use ($value) {
                $q->whereIn('tags.id', $value);
            });
        }

        return $query;
    }
}
