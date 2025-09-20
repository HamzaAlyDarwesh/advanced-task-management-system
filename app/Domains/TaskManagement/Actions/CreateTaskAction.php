<?php

namespace App\Domains\TaskManagement\Actions;

use App\Core\Enums\OperationType;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Support\Facades\DB;

class CreateTaskAction
{
    public function __construct(
        protected Task $task,
        protected TaskLog $taskLog
    ) {}

    /**
     * Execute the create task action.
     */
    public function execute(array $data, ?User $user = null): Task
    {
        return DB::transaction(function () use ($data, $user) {
            // Extract tag IDs before creating task
            $tagIds = $data['tag_ids'] ?? [];
            unset($data['tag_ids']);

            // Create the task
            $task = $this->task->create($data);

            // Attach tags if provided
            if (! empty($tagIds)) {
                $task->tags()->attach($tagIds);
            }

            // Create audit log
            $this->createAuditLog($task, $user, $data);

            // Load relationships for response
            $task->load(['assignedUser', 'tags']);

            return $task;
        });
    }

    /**
     * Create audit log for task creation.
     */
    protected function createAuditLog(Task $task, ?User $user, array $data): void
    {
        $this->taskLog->create([
            'task_id' => $task->id,
            'user_id' => $user?->id,
            'operation_type' => OperationType::CREATE,
            'changes' => [
                'created' => $data,
                'tags_attached' => $data['tag_ids'] ?? [],
            ],
        ]);
    }
}
