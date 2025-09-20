<?php

namespace App\Domains\TagManagement\Actions;

use App\Domains\TagManagement\Models\Tag;
use App\Domains\TagManagement\Requests\UpdateTagRequest;

class UpdateTagAction
{
    public function __construct(
        protected Tag $tag
    ) {}

    public function execute(int $tagId, UpdateTagRequest $request): Tag
    {
        $tag = $this->tag->findOrFail($tagId);
        $validatedData = $request->validated();

        // Only update fields that are provided
        if (isset($validatedData['name'])) {
            $tag->name = $validatedData['name'];
        }

        if (isset($validatedData['color'])) {
            $tag->color = $validatedData['color'];
        }

        $tag->save();

        return $tag->fresh();
    }
}
