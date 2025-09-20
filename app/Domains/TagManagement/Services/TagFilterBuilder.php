<?php

namespace App\Domains\TagManagement\Services;

use App\Domains\TagManagement\Pipeline\TagFilterPipeline;
use App\Domains\TagManagement\Requests\TagFilterRequest;

class TagFilterBuilder
{
    public function __construct(
        protected TagFilterPipeline $filterPipeline
    ) {}

    public function buildFilters(TagFilterRequest $request): array
    {
        $filters = $request->getFilters();

        // Handle date range filter
        if ($filters['created_from'] || $filters['created_to']) {
            $filters['created_date_range'] = [
                'created_from' => $filters['created_from'],
                'created_to' => $filters['created_to'],
            ];
            unset($filters['created_from'], $filters['created_to']);
        }

        // Remove empty filters
        return array_filter($filters, function ($value) {
            return ! is_null($value) && $value !== '';
        });
    }
}
