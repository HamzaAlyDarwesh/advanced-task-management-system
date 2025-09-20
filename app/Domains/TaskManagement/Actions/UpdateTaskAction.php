<?php

namespace App\Domains\TaskManagement\Actions;

use App\Core\Enums\OperationType;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Support\Facades\DB;

class UpdateTaskAction
{
    public function __construct(
        protected Task $task,
        protected TaskLog $taskLog
    ) {}

    public function execute(int $taskId, array $data, ?User $user = null): Task
    {
        $task = $this->task->findOrFail($taskId);

        // Apply authorization check
        if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You are not authorized to update this task.'
            );
        }

        // Check for optimistic locking conflict (outside transaction)
        if (isset($data['version']) && $data['version'] !== $task->version) {
            throw new \Symfony\Component\HttpKernel\Exception\ConflictHttpException(
                'The task has been modified by another user. Please refresh and try again.'
            );
        }

        return DB::transaction(function () use ($task, $data, $user) {
            $originalData = $task->toArray();
            $tagIds = $data['tag_ids'] ?? null;
            unset($data['tag_ids']);

            // Remove version from update data as it will be auto-incremented
            unset($data['version']);

            $task->update($data);

            if ($tagIds !== null) {
                $task->tags()->sync($tagIds);
            }

            $this->createAuditLog($task, $user, $originalData, $data);

            $task->load(['assignedUser', 'tags']);

            return $task;
        });
    }

    protected function createAuditLog(Task $task, ?User $user, array $originalData, array $newData): void
    {
        $changes = array_diff_assoc($newData, $originalData);

        if (! empty($changes)) {
            $this->taskLog->create([
                'task_id' => $task->id,
                'user_id' => $user?->id,
                'operation_type' => OperationType::UPDATE,
                'changes' => [
                    'before' => $originalData,
                    'after' => $newData,
                ],
            ]);
        }
    }
}
