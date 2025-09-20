<?php

namespace App\Domains\TaskManagement\Controllers;

use App\Core\Abstracts\BaseController;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Resources\TaskResource;
use App\Domains\TaskManagement\Services\TaskService;
use Illuminate\Http\JsonResponse;

class TaskStatusController extends BaseController
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    /**
     * Toggle task status.
     */
    public function toggle(Task $task): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();

            // Check authorization
            if ($user && ! $user->isAdmin() && $task->assigned_to !== $user->id) {
                return $this->forbiddenResponse($this->getMessage('FORBIDDEN'));
            }

            $updatedTask = $this->taskService->toggleTaskStatus($task->id, $user);
            $taskResource = new TaskResource($updatedTask);

            return $this->successResponse(
                $taskResource,
                $this->getMessage('TASK_STATUS_TOGGLED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'toggle task status');
        }
    }
}
