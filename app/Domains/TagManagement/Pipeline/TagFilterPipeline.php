<?php

namespace App\Domains\TagManagement\Pipeline;

use App\Core\Pipeline\FilterPipeline;
use App\Domains\TagManagement\Filters\ColorFilter;
use App\Domains\TagManagement\Filters\CreatedDateRangeFilter;
use App\Domains\TagManagement\Filters\NameFilter;
use App\Domains\TagManagement\Filters\SearchFilter;

class TagFilterPipeline extends FilterPipeline
{
    public function __construct()
    {
        parent::__construct([
            new NameFilter,
            new ColorFilter,
            new SearchFilter,
            new CreatedDateRangeFilter,
        ]);
    }

    public function getFilterName(\App\Core\Contracts\FilterInterface $filter): string
    {
        // Map filter classes to their parameter names
        $mapping = [
            NameFilter::class => 'name',
            ColorFilter::class => 'color',
            SearchFilter::class => 'keyword',
            CreatedDateRangeFilter::class => 'created_date_range',
        ];

        return $mapping[get_class($filter)] ?? parent::getFilterName($filter);
    }
}
