<?php

namespace App\Domains\TaskManagement\Actions;

use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Collection;

class GetTaskLogsAction
{
    public function __construct(
        protected Task $task,
        protected TaskLog $taskLog
    ) {}

    public function execute(int $taskId, ?User $user = null, int $limit = 50): Collection
    {
        // First verify the task exists and user has access
        $task = $this->task->findOrFail($taskId);

        // Apply authorization check if user is provided
        if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You are not authorized to view logs for this task.'
            );
        }

        // Get task logs with user information
        return $this->taskLog->where('task_id', $taskId)
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
