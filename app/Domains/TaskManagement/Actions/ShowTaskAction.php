<?php

namespace App\Domains\TaskManagement\Actions;

use App\Domains\TaskManagement\Models\Task;
use App\Domains\UserManagement\Models\User;

class ShowTaskAction
{
    public function __construct(
        protected Task $task
    ) {}

    /**
     * Execute the show task action.
     */
    public function execute(int $taskId, ?User $user = null): Task
    {
        $query = $this->task->newQuery();

        // Load relationships
        $query->with([
            'assignedUser:id,name,email,role',
            'tags:id,name,color',
            'taskLogs' => function ($query) {
                $query->with('user:id,name,email')
                    ->latest()
                    ->limit(10); // Limit to last 10 logs for performance
            },
        ]);

        $task = $query->findOrFail($taskId);

        // Apply authorization check after fetching the task
        if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You are not authorized to view this task.'
            );
        }

        return $task;
    }
}
