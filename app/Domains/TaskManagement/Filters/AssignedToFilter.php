<?php

namespace App\Domains\TaskManagement\Filters;

use App\Core\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

class AssignedToFilter implements FilterInterface
{
    public function apply(Builder $query, $value): Builder
    {
        return $query->where('assigned_to', $value);
    }
}
