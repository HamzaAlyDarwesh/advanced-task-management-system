<?php

namespace App\Core\Contracts;

use Illuminate\Database\Eloquent\Builder;

/**
 * FilterInterface
 */
interface FilterInterface
{
    /**
     * Apply the filter to the query builder.
     */
    public function apply(Builder $query, $value): Builder;
}
