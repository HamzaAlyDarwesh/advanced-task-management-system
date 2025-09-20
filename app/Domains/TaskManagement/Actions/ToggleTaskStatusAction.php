<?php

namespace App\Domains\TaskManagement\Actions;

use App\Core\Enums\OperationType;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Support\Facades\DB;

class ToggleTaskStatusAction
{
    public function __construct(
        protected Task $task,
        protected TaskLog $taskLog
    ) {}

    public function execute(int $taskId, ?User $user = null): Task
    {
        return DB::transaction(function () use ($taskId, $user) {
            $task = $this->task->findOrFail($taskId);

            // Apply authorization check
            if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    'You are not authorized to toggle status of this task.'
                );
            }

            $oldStatus = $task->status;
            $task->toggleStatus();
            $newStatus = $task->status;

            $this->createAuditLog($task, $user, $oldStatus, $newStatus);

            $task->load(['assignedUser', 'tags']);

            return $task;
        });
    }

    protected function createAuditLog(Task $task, ?User $user, $oldStatus, $newStatus): void
    {
        $this->taskLog->create([
            'task_id' => $task->id,
            'user_id' => $user?->id,
            'operation_type' => OperationType::UPDATE,
            'changes' => [
                'status_changed' => [
                    'from' => $oldStatus->value,
                    'to' => $newStatus->value,
                ],
                'version_incremented' => true,
            ],
        ]);
    }
}
