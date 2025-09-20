<?php

namespace App\Core\Pipeline;

use App\Core\Contracts\PipelineInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * QueryPipeline Class
 */
class QueryPipeline implements PipelineInterface
{
    public function process($data, callable $next)
    {
        $query = $data['query'] ?? null;
        $sortFields = $data['sort_fields'] ?? [];
        $paginationParams = $data['pagination_params'] ?? [];

        if (! $query instanceof Builder) {
            throw new \InvalidArgumentException('Query must be an instance of Builder');
        }

        // Apply sorting
        $this->applySorting($query, $sortFields);

        // Apply pagination
        $result = $this->applyPagination($query, $paginationParams);

        $data['result'] = $result;

        return $next($data);
    }

    /**
     * Apply sorting to the query.
     */
    protected function applySorting(Builder $query, array $sortFields): void
    {
        foreach ($sortFields as $field => $direction) {
            $query->orderBy($field, $direction);
        }

        // Default sorting if none specified
        if (empty($sortFields)) {
            $query->orderBy('created_at', 'desc');
        }
    }

    /**
     * Apply pagination to the query.
     */
    protected function applyPagination(Builder $query, array $paginationParams): LengthAwarePaginator
    {
        if ($paginationParams['type'] === 'offset') {
            return $query->offset($paginationParams['offset'])
                ->limit($paginationParams['limit'])
                ->paginate($paginationParams['limit'], ['*'], 'page', 1);
        }

        return $query->paginate(
            $paginationParams['per_page'],
            ['*'],
            'page',
            $paginationParams['page']
        );
    }
}
