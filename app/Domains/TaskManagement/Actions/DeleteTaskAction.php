<?php

namespace App\Domains\TaskManagement\Actions;

use App\Core\Enums\OperationType;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Support\Facades\DB;

class DeleteTaskAction
{
    public function __construct(
        protected Task $task,
        protected TaskLog $taskLog
    ) {}

    public function execute(int $taskId, ?User $user = null): bool
    {
        return DB::transaction(function () use ($taskId, $user) {
            $task = $this->task->findOrFail($taskId);

            // Apply authorization check
            if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    'You are not authorized to delete this task.'
                );
            }

            $taskData = $task->toArray();

            $this->createAuditLog($task, $user, $taskData);

            return $task->delete();
        });
    }

    protected function createAuditLog(Task $task, ?User $user, array $taskData): void
    {
        $this->taskLog->create([
            'task_id' => $task->id,
            'user_id' => $user?->id,
            'operation_type' => OperationType::DELETE,
            'changes' => [
                'deleted_task' => $taskData,
                'deleted_at' => now()->toISOString(),
            ],
        ]);
    }
}
