<?php

namespace App\Domains\TaskManagement\Controllers;

use App\Core\Abstracts\BaseController;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Requests\CreateTaskRequest;
use App\Domains\TaskManagement\Requests\TaskFilterRequest;
use App\Domains\TaskManagement\Requests\UpdateTaskRequest;
use App\Domains\TaskManagement\Resources\TaskCollection;
use App\Domains\TaskManagement\Resources\TaskLogResource;
use App\Domains\TaskManagement\Resources\TaskResource;
use App\Domains\TaskManagement\Services\TaskService;
use Illuminate\Http\JsonResponse;

class TaskController extends BaseController
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    /**
     * Display a listing of tasks with filtering, pagination, sorting, and search.
     */
    public function index(TaskFilterRequest $request): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $tasks = $this->taskService->getTasksFromRequest($request, $user);
            $taskCollection = new TaskCollection($tasks);

            return $this->successResponse(
                $taskCollection,
                $this->getMessage('TASK_LIST_RETRIEVED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'retrieve tasks');
        }
    }

    /**
     * Store a newly created task.
     */
    public function store(CreateTaskRequest $request): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $task = $this->taskService->createTask($request, $user);
            $taskResource = new TaskResource($task);

            return $this->createdResponse(
                $taskResource,
                $this->getMessage('TASK_CREATED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'create task');
        }
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $task = $this->taskService->getTaskWithRelations($task->id, $user);
            $taskResource = new TaskResource($task);

            return $this->successResponse(
                $taskResource,
                $this->getMessage('TASK_RETRIEVED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'retrieve task');
        }
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $updatedTask = $this->taskService->updateTask($request, $task->id, $user);
            $taskResource = new TaskResource($updatedTask);

            return $this->successResponse(
                $taskResource,
                $this->getMessage('TASK_UPDATED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'update task');
        }
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $deleted = $this->taskService->deleteTask($task->id, $user);

            if (! $deleted) {
                return $this->serverErrorResponse('Failed to delete task');
            }

            return $this->successResponse(
                null,
                $this->getMessage('TASK_DELETED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'delete task');
        }
    }

    /**
     * Restore a soft-deleted task.
     */
    public function restore(int $id): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $restoredTask = $this->taskService->restoreTask($id, $user);
            $taskResource = new TaskResource($restoredTask);

            return $this->successResponse(
                $taskResource,
                $this->getMessage('TASK_RESTORED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'restore task');
        }
    }

    /**
     * Get audit logs for a task.
     */
    public function logs(Task $task): JsonResponse
    {
        try {
            $user = $this->getCurrentUser();
            $logs = $this->taskService->getTaskLogs($task->id, $user);
            $logResources = TaskLogResource::collection($logs);

            return $this->successResponse(
                $logResources,
                $this->getMessage('TASK_LOGS_RETRIEVED')
            );

        } catch (\Exception $e) {
            return $this->handleException($e, 'retrieve task logs');
        }
    }
}
