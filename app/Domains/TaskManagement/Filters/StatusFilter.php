<?php

namespace App\Domains\TaskManagement\Filters;

use App\Core\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

class StatusFilter implements FilterInterface
{
    public function apply(Builder $query, $value): Builder
    {
        return $query->where('status', $value);
    }
}
