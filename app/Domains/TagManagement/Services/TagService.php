<?php

namespace App\Domains\TagManagement\Services;

use App\Core\Abstracts\BaseService;
use App\Domains\TagManagement\Actions\CreateTagAction;
use App\Domains\TagManagement\Actions\DeleteTagAction;
use App\Domains\TagManagement\Actions\UpdateTagAction;
use App\Domains\TagManagement\Models\Tag;
use App\Domains\TagManagement\Pipeline\TagFilterPipeline;
use App\Domains\TagManagement\Pipeline\TagQueryPipeline;
use App\Domains\TagManagement\Requests\CreateTagRequest;
use App\Domains\TagManagement\Requests\TagFilterRequest;
use App\Domains\TagManagement\Requests\UpdateTagRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TagService extends BaseService
{
    public function __construct(
        protected TagFilterPipeline $filterPipeline,
        protected TagQueryPipeline $queryPipeline,
        protected TagFilterBuilder $filterBuilder,
        protected CreateTagAction $createTagAction,
        protected UpdateTagAction $updateTagAction,
        protected DeleteTagAction $deleteTagAction
    ) {}

    /**
     * Get filtered tags with pagination, sorting, and search using pipeline pattern.
     */
    public function getFilteredTags(array $filters = [], array $sortFields = [], array $paginationParams = []): LengthAwarePaginator
    {
        $query = Tag::query();

        // Apply filters using the filter pipeline
        $result = $this->filterPipeline->process([
            'query' => $query,
            'filters' => $filters,
        ], function ($data) {
            return $data; // Return the data with modified query
        });

        // Get the modified query from the pipeline result
        $query = $result['query'];

        // Apply sorting
        $sortBy = $sortFields['sort_by'] ?? 'created_at';
        $sortDirection = $sortFields['sort_direction'] ?? 'desc';
        $query->orderBy($sortBy, $sortDirection);

        // Apply pagination
        $page = $paginationParams['page'] ?? 1;
        $perPage = $paginationParams['per_page'] ?? 15;

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Get tags from request using pipeline pattern.
     */
    public function getTagsFromRequest(TagFilterRequest $request): LengthAwarePaginator
    {
        $filters = $this->filterBuilder->buildFilters($request);
        $sortFields = $request->getSortFields();
        $paginationParams = $request->getPaginationParams();

        return $this->getFilteredTags($filters, $sortFields, $paginationParams);
    }

    /**
     * Create a new tag.
     */
    public function createTag(CreateTagRequest $request): Tag
    {
        return $this->createTagAction->execute($request);
    }

    /**
     * Update an existing tag.
     */
    public function updateTag(int $tagId, UpdateTagRequest $request): Tag
    {
        return $this->updateTagAction->execute($tagId, $request);
    }

    /**
     * Delete a tag.
     */
    public function deleteTag(int $tagId): bool
    {
        return $this->deleteTagAction->execute($tagId);
    }
}
