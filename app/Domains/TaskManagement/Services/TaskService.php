<?php

namespace App\Domains\TaskManagement\Services;

use App\Core\Abstracts\BaseService;
use App\Domains\TaskManagement\Actions\CreateTaskAction;
use App\Domains\TaskManagement\Actions\DeleteTaskAction;
use App\Domains\TaskManagement\Actions\GetTaskLogsAction;
use App\Domains\TaskManagement\Actions\RestoreTaskAction;
use App\Domains\TaskManagement\Actions\ShowTaskAction;
use App\Domains\TaskManagement\Actions\ToggleTaskStatusAction;
use App\Domains\TaskManagement\Actions\UpdateTaskAction;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Pipeline\TaskFilterPipeline;
use App\Domains\TaskManagement\Pipeline\TaskQueryPipeline;
use App\Domains\TaskManagement\Requests\CreateTaskRequest;
use App\Domains\TaskManagement\Requests\TaskFilterRequest;
use App\Domains\TaskManagement\Requests\UpdateTaskRequest;
use App\Domains\UserManagement\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TaskService extends BaseService
{
    public function __construct(
        protected TaskFilterPipeline $filterPipeline,
        protected TaskQueryPipeline $queryPipeline,
        protected TaskFilterBuilder $filterBuilder,
        protected CreateTaskAction $createTaskAction,
        protected ShowTaskAction $showTaskAction,
        protected UpdateTaskAction $updateTaskAction,
        protected ToggleTaskStatusAction $toggleTaskStatusAction,
        protected DeleteTaskAction $deleteTaskAction,
        protected RestoreTaskAction $restoreTaskAction,
        protected GetTaskLogsAction $getTaskLogsAction
    ) {}

    /**
     * Get filtered tasks with pagination, sorting, and search using pipeline pattern.
     */
    public function getFilteredTasks(array $filters = [], array $sortFields = [], array $paginationParams = []): LengthAwarePaginator
    {
        $query = Task::query()->with(['assignedUser', 'tags']);

        $data = [
            'query' => $query,
            'filters' => $filters,
            'sort_fields' => $sortFields,
            'pagination_params' => $paginationParams,
        ];

        // Process through pipelines
        $result = $this->filterPipeline->process($data, function ($data) {
            return $this->queryPipeline->process($data, function ($data) {
                return $data['result'];
            });
        });

        return $result;
    }

    /**
     * Get filtered tasks from request using pipeline pattern.
     */
    public function getTasksFromRequest(TaskFilterRequest $request, ?User $user = null): LengthAwarePaginator
    {
        $filters = $this->filterBuilder->buildFromRequest($request);

        // Apply role-based filtering
        if ($user && ! $user->isAdmin()) {
            // Regular users can only see their own tasks
            $filters['assigned_to'] = $user->id;
        }

        $sortFields = $request->getSortFields();
        $paginationParams = $request->getPaginationParams();

        return $this->getFilteredTasks($filters, $sortFields, $paginationParams);
    }

    /**
     * Create a new task.
     */
    public function createTask(CreateTaskRequest $request, ?User $user = null): Task
    {
        $data = $request->getValidatedData();
        $data['tag_ids'] = $request->getTagIds();

        // If no assigned_to is specified and user is authenticated, assign to current user
        if (!isset($data['assigned_to']) && $user) {
            $data['assigned_to'] = $user->id;
        }

        return $this->createTaskAction->execute($data, $user);
    }

    /**
     * Get a single task by ID.
     */
    public function getTask(int $taskId, ?User $user = null): Task
    {
        return $this->showTaskAction->execute($taskId, $user);
    }

    /**
     * Get a single task by ID with authorization check.
     */
    public function getTaskWithAuth(int $taskId, User $user): Task
    {
        return $this->showTaskAction->execute($taskId, $user);
    }

    /**
     * Get a single task by ID with relationships loaded and authorization check.
     */
    public function getTaskWithRelations(int $taskId, ?User $user = null): Task
    {
        $task = $this->showTaskAction->execute($taskId, $user);

        // Load relationships
        $task->load(['assignedUser', 'tags', 'taskLogs' => function ($query) {
            $query->with('user:id,name,email')->latest()->limit(10);
        }]);

        return $task;
    }

    /**
     * Update a task.
     */
    public function updateTask(UpdateTaskRequest $request, int $taskId, ?User $user = null): Task
    {
        $data = $request->getValidatedData();
        $data['tag_ids'] = $request->getTagIds();

        return $this->updateTaskAction->execute($taskId, $data, $user);
    }

    /**
     * Toggle task status.
     */
    public function toggleTaskStatus(int $taskId, ?User $user = null): Task
    {
        return $this->toggleTaskStatusAction->execute($taskId, $user);
    }

    /**
     * Delete a task.
     */
    public function deleteTask(int $taskId, ?User $user = null): bool
    {
        return $this->deleteTaskAction->execute($taskId, $user);
    }

    /**
     * Restore a soft-deleted task.
     */
    public function restoreTask(int $taskId, ?User $user = null): Task
    {
        return $this->restoreTaskAction->execute($taskId, $user);
    }

    /**
     * Get task logs.
     */
    public function getTaskLogs(int $taskId, ?User $user = null, int $limit = 50): Collection
    {
        return $this->getTaskLogsAction->execute($taskId, $user, $limit);
    }
}
