<?php

namespace App\Domains\TaskManagement\Actions;

use App\Core\Enums\OperationType;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Support\Facades\DB;

class RestoreTaskAction
{
    public function __construct(
        protected Task $task,
        protected TaskLog $taskLog
    ) {}

    public function execute(int $taskId, ?User $user = null): Task
    {
        return DB::transaction(function () use ($taskId, $user) {
            $task = $this->task->withTrashed()->findOrFail($taskId);

            // Apply authorization check
            if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    'You are not authorized to restore this task.'
                );
            }

            if (! $task->trashed()) {
                throw new \Exception('Task is not deleted and cannot be restored.');
            }

            $task->restore();

            $this->createAuditLog($task, $user);

            $task->load(['assignedUser', 'tags']);

            return $task;
        });
    }

    protected function createAuditLog(Task $task, ?User $user): void
    {
        $this->taskLog->create([
            'task_id' => $task->id,
            'user_id' => $user?->id,
            'operation_type' => OperationType::RESTORE,
            'changes' => [
                'restored_at' => now()->toISOString(),
                'restored_by' => $user?->name ?? 'System',
            ],
        ]);
    }
}
