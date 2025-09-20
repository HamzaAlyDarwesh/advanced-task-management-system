<?php

namespace App\Domains\TaskManagement\Pipeline;

use App\Core\Pipeline\FilterPipeline;
use App\Domains\TaskManagement\Filters\AssignedToFilter;
use App\Domains\TaskManagement\Filters\DueDateRangeFilter;
use App\Domains\TaskManagement\Filters\PriorityFilter;
use App\Domains\TaskManagement\Filters\SearchFilter;
use App\Domains\TaskManagement\Filters\StatusFilter;
use App\Domains\TaskManagement\Filters\TagsFilter;

class TaskFilterPipeline extends FilterPipeline
{
    public function __construct()
    {
        parent::__construct([
            new StatusFilter,
            new PriorityFilter,
            new AssignedToFilter,
            new TagsFilter,
            new DueDateRangeFilter,
            new SearchFilter,
        ]);
    }

    /**
     * Override to provide custom filter name mapping.
     */
    protected function getFilterName(\App\Core\Contracts\FilterInterface $filter): string
    {
        $className = class_basename($filter);

        // Custom mapping for specific filters
        return match ($className) {
            'AssignedToFilter' => 'assigned_to',
            'DueDateRangeFilter' => 'due_date_range',
            'SearchFilter' => 'keyword',
            'TagsFilter' => 'tags',
            default => strtolower(str_replace('Filter', '', $className))
        };
    }
}
