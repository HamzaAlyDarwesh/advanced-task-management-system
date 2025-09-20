<?php

namespace App\Domains\TagManagement\Filters;

use App\Core\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

class CreatedDateRangeFilter implements FilterInterface
{
    public function apply(Builder $query, $value): Builder
    {
        if (empty($value) || ! is_array($value)) {
            return $query;
        }

        $from = $value['created_from'] ?? null;
        $to = $value['created_to'] ?? null;

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }
}
