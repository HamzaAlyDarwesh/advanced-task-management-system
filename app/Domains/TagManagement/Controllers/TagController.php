<?php

namespace App\Domains\TagManagement\Controllers;

use App\Core\Abstracts\BaseController;
use App\Domains\TagManagement\Models\Tag;
use App\Domains\TagManagement\Requests\CreateTagRequest;
use App\Domains\TagManagement\Requests\TagFilterRequest;
use App\Domains\TagManagement\Requests\UpdateTagRequest;
use App\Domains\TagManagement\Resources\TagCollection;
use App\Domains\TagManagement\Resources\TagResource;
use App\Domains\TagManagement\Services\TagService;
use Illuminate\Http\JsonResponse;

class TagController extends BaseController
{
    public function __construct(
        protected TagService $tagService
    ) {}

    /**
     * Display a listing of tags with filtering, pagination, and sorting.
     */
    public function index(TagFilterRequest $request): JsonResponse
    {
        try {
            $tags = $this->tagService->getTagsFromRequest($request);
            $tagCollection = new TagCollection($tags);

            return $this->successResponse(
                $tagCollection,
                $this->getMessage('TAG_LIST_RETRIEVED')
            );

        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Failed to retrieve tags: '.$e->getMessage()
            );
        }
    }

    /**
     * Store a newly created tag.
     */
    public function store(CreateTagRequest $request): JsonResponse
    {
        try {
            $tag = $this->tagService->createTag($request);
            $tagResource = new TagResource($tag);

            return $this->createdResponse(
                $tagResource,
                $this->getMessage('TAG_CREATED')
            );

        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Failed to create tag: '.$e->getMessage()
            );
        }
    }

    /**
     * Update the specified tag.
     */
    public function update(UpdateTagRequest $request, Tag $tag): JsonResponse
    {
        try {
            $updatedTag = $this->tagService->updateTag($tag->id, $request);
            $tagResource = new TagResource($updatedTag);

            return $this->successResponse(
                $tagResource,
                $this->getMessage('TAG_UPDATED')
            );

        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Failed to update tag: '.$e->getMessage()
            );
        }
    }

    /**
     * Remove the specified tag from storage.
     */
    public function destroy(Tag $tag): JsonResponse
    {
        try {
            $this->tagService->deleteTag($tag->id);

            return $this->successResponse(
                null,
                $this->getMessage('TAG_DELETED')
            );

        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Failed to delete tag: '.$e->getMessage()
            );
        }
    }
}
