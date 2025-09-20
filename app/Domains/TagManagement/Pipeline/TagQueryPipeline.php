<?php

namespace App\Domains\TagManagement\Pipeline;

use App\Core\Pipeline\QueryPipeline;
use App\Domains\TagManagement\Models\Tag;

class TagQueryPipeline extends QueryPipeline
{
    protected string $model = Tag::class;

    protected array $allowedSortFields = ['name', 'color', 'created_at', 'updated_at'];

    protected string $defaultSortField = 'created_at';

    protected string $defaultSortDirection = 'desc';
}
