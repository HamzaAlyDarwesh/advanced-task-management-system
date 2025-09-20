<?php

namespace App\Domains\TaskManagement\DTOs;

use App\Core\Abstracts\BaseDTO;
use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use Carbon\Carbon;

/**
 * Task DTO
 *
 * Data Transfer Object for Task data with validation and type safety.
 */
class TaskDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?TaskStatus $status = null,
        public ?TaskPriority $priority = null,
        public ?Carbon $due_date = null,
        public ?int $assigned_to = null,
        public ?int $version = null,
        public ?array $metadata = null,
        public ?array $tag_ids = null,
        public ?Carbon $created_at = null,
        public ?Carbon $updated_at = null,
        public ?Carbon $deleted_at = null,
    ) {}

    /**
     * Create a TaskDTO from a Task model.
     */
    public static function fromModel($task): static
    {
        return new static(
            id: $task->id,
            title: $task->title,
            description: $task->description,
            status: $task->status,
            priority: $task->priority,
            due_date: $task->due_date,
            assigned_to: $task->assigned_to,
            version: $task->version,
            metadata: $task->metadata,
            tag_ids: $task->tags->pluck('id')->toArray(),
            created_at: $task->created_at,
            updated_at: $task->updated_at,
            deleted_at: $task->deleted_at,
        );
    }

    /**
     * Create a TaskDTO for creating a new task.
     */
    public static function forCreate(array $data): static
    {
        return new static(
            title: $data['title'] ?? null,
            description: $data['description'] ?? null,
            status: isset($data['status']) ? TaskStatus::from($data['status']) : null,
            priority: isset($data['priority']) ? TaskPriority::from($data['priority']) : null,
            due_date: isset($data['due_date']) ? Carbon::parse($data['due_date']) : null,
            assigned_to: $data['assigned_to'] ?? null,
            metadata: $data['metadata'] ?? null,
            tag_ids: $data['tag_ids'] ?? null,
        );
    }

    /**
     * Create a TaskDTO for updating a task.
     */
    public static function forUpdate(array $data): static
    {
        return new static(
            id: $data['id'] ?? null,
            title: $data['title'] ?? null,
            description: $data['description'] ?? null,
            status: isset($data['status']) ? TaskStatus::from($data['status']) : null,
            priority: isset($data['priority']) ? TaskPriority::from($data['priority']) : null,
            due_date: isset($data['due_date']) ? Carbon::parse($data['due_date']) : null,
            assigned_to: $data['assigned_to'] ?? null,
            version: $data['version'] ?? null,
            metadata: $data['metadata'] ?? null,
            tag_ids: $data['tag_ids'] ?? null,
        );
    }

    /**
     * Validate the DTO data.
     */
    public function validate(): bool
    {
        $errors = $this->getValidationErrors();

        return empty($errors);
    }

    /**
     * Get validation errors.
     */
    public function getValidationErrors(): array
    {
        $errors = [];

        if (empty($this->title)) {
            $errors['title'] = 'Title is required.';
        } elseif (strlen($this->title) > 255) {
            $errors['title'] = 'Title must not exceed 255 characters.';
        }

        if ($this->description && strlen($this->description) > 1000) {
            $errors['description'] = 'Description must not exceed 1000 characters.';
        }

        if ($this->status && ! in_array($this->status, TaskStatus::cases())) {
            $errors['status'] = 'Invalid status value.';
        }

        if ($this->priority && ! in_array($this->priority, TaskPriority::cases())) {
            $errors['priority'] = 'Invalid priority value.';
        }

        if ($this->due_date && $this->due_date->isPast()) {
            $errors['due_date'] = 'Due date must be in the future.';
        }

        if ($this->assigned_to && $this->assigned_to <= 0) {
            $errors['assigned_to'] = 'Assigned user ID must be positive.';
        }

        return $errors;
    }

    /**
     * Get only the data needed for creating a task.
     */
    public function getCreateData(): array
    {
        return array_filter([
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,
            'due_date' => $this->due_date?->toDateTimeString(),
            'assigned_to' => $this->assigned_to,
            'metadata' => $this->metadata,
        ], function ($value) {
            return $value !== null;
        });
    }

    /**
     * Get only the data needed for updating a task.
     */
    public function getUpdateData(): array
    {
        return array_filter([
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status?->value,
            'priority' => $this->priority?->value,
            'due_date' => $this->due_date?->toDateTimeString(),
            'assigned_to' => $this->assigned_to,
            'metadata' => $this->metadata,
            'version' => $this->version,
        ], function ($value) {
            return $value !== null;
        });
    }

    /**
     * Check if the task is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date &&
               $this->due_date->isPast() &&
               $this->status !== TaskStatus::COMPLETED;
    }

    /**
     * Get the task status as a string.
     */
    public function getStatusString(): string
    {
        return $this->status?->value ?? 'unknown';
    }

    /**
     * Get the task priority as a string.
     */
    public function getPriorityString(): string
    {
        return $this->priority?->value ?? 'unknown';
    }
}
