<?php

namespace App\Domains\TagManagement\Actions;

use App\Domains\TagManagement\Models\Tag;
use App\Domains\TagManagement\Requests\CreateTagRequest;

class CreateTagAction
{
    public function __construct(
        protected Tag $tag
    ) {}

    public function execute(CreateTagRequest $request): Tag
    {
        $validatedData = $request->validated();

        return $this->tag->create([
            'name' => $validatedData['name'],
            'color' => $validatedData['color'],
        ]);
    }
}
