<?php

namespace App\Core\Pipeline;

use App\Core\Contracts\FilterInterface;
use App\Core\Contracts\PipelineInterface;
use Illuminate\Database\Eloquent\Builder;

/**
 * FilterPipeline Class
 */
class FilterPipeline implements PipelineInterface
{
    protected array $filters = [];

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * Process the pipeline with the given data.
     */
    public function process($data, callable $next)
    {
        $query = $data['query'] ?? null;
        $filters = $data['filters'] ?? [];

        if (! $query instanceof Builder) {
            throw new \InvalidArgumentException('Query must be an instance of Builder');
        }

        foreach ($this->filters as $filter) {
            $filterName = $this->getFilterName($filter);

            if (isset($filters[$filterName]) && $filters[$filterName] !== null) {
                $query = $filter->apply($query, $filters[$filterName]);
            }
        }

        $data['query'] = $query;

        return $next($data);
    }

    /**
     * Get the filter name from the filter class.
     */
    protected function getFilterName(FilterInterface $filter): string
    {
        $className = class_basename($filter);

        return strtolower(str_replace('Filter', '', $className));
    }
}
