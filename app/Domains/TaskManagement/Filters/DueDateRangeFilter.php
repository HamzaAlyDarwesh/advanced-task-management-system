<?php

namespace App\Domains\TaskManagement\Filters;

use App\Core\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

class DueDateRangeFilter implements FilterInterface
{
    public function apply(Builder $query, $value): Builder
    {
        if (is_array($value) && isset($value['start']) && isset($value['end'])) {
            return $query->whereBetween('due_date', [$value['start'], $value['end']]);
        }

        return $query;
    }
}
