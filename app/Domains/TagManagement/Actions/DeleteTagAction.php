<?php

namespace App\Domains\TagManagement\Actions;

use App\Domains\TagManagement\Models\Tag;

class DeleteTagAction
{
    public function __construct(
        protected Tag $tag
    ) {}

    public function execute(int $tagId): bool
    {
        $tag = $this->tag->findOrFail($tagId);

        // Check if tag is being used by any tasks
        if ($tag->tasks()->count() > 0) {
            throw new \Exception('Cannot delete tag that is being used by tasks.');
        }

        return $tag->delete();
    }
}
