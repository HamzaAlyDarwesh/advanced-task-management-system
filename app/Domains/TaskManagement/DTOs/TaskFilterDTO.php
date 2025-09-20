<?php

namespace App\Domains\TaskManagement\DTOs;

use App\Core\Abstracts\BaseDTO;
use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use Carbon\Carbon;

/**
 * Task Filter DTO
 *
 * Data Transfer Object for Task filtering parameters with validation.
 */
class TaskFilterDTO extends BaseDTO
{
    public function __construct(
        public ?string $status = null,
        public ?string $priority = null,
        public ?int $assigned_to = null,
        public ?array $tags = null,
        public ?string $due_date_from = null,
        public ?string $due_date_to = null,
        public ?string $keyword = null,
        public ?string $sort_by = null,
        public ?string $sort_direction = 'asc',
        public ?int $per_page = 15,
        public ?int $page = 1,
    ) {}

    /**
     * Create a TaskFilterDTO from request data.
     */
    public static function fromRequest(array $data): static
    {
        return new static(
            status: $data['status'] ?? null,
            priority: $data['priority'] ?? null,
            assigned_to: isset($data['assigned_to']) ? (int) $data['assigned_to'] : null,
            tags: $data['tags'] ?? null,
            due_date_from: $data['due_date_from'] ?? null,
            due_date_to: $data['due_date_to'] ?? null,
            keyword: $data['keyword'] ?? null,
            sort_by: $data['sort_by'] ?? null,
            sort_direction: $data['sort_direction'] ?? 'asc',
            per_page: isset($data['per_page']) ? (int) $data['per_page'] : 15,
            page: isset($data['page']) ? (int) $data['page'] : 1,
        );
    }

    /**
     * Validate the filter data.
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

        if ($this->status && ! in_array($this->status, array_column(TaskStatus::cases(), 'value'))) {
            $errors['status'] = 'Invalid status value.';
        }

        if ($this->priority && ! in_array($this->priority, array_column(TaskPriority::cases(), 'value'))) {
            $errors['priority'] = 'Invalid priority value.';
        }

        if ($this->assigned_to && $this->assigned_to <= 0) {
            $errors['assigned_to'] = 'Assigned user ID must be positive.';
        }

        if ($this->tags && ! is_array($this->tags)) {
            $errors['tags'] = 'Tags must be an array.';
        }

        if ($this->due_date_from && ! $this->isValidDate($this->due_date_from)) {
            $errors['due_date_from'] = 'Invalid due date from format.';
        }

        if ($this->due_date_to && ! $this->isValidDate($this->due_date_to)) {
            $errors['due_date_to'] = 'Invalid due date to format.';
        }

        if ($this->due_date_from && $this->due_date_to &&
            Carbon::parse($this->due_date_from)->gt(Carbon::parse($this->due_date_to))) {
            $errors['due_date_range'] = 'Due date from must be before due date to.';
        }

        if ($this->sort_direction && ! in_array($this->sort_direction, ['asc', 'desc'])) {
            $errors['sort_direction'] = 'Sort direction must be asc or desc.';
        }

        if ($this->per_page && ($this->per_page < 1 || $this->per_page > 100)) {
            $errors['per_page'] = 'Per page must be between 1 and 100.';
        }

        if ($this->page && $this->page < 1) {
            $errors['page'] = 'Page must be greater than 0.';
        }

        return $errors;
    }

    /**
     * Check if a date string is valid.
     */
    private function isValidDate(string $date): bool
    {
        try {
            Carbon::parse($date);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get the due date range as Carbon instances.
     */
    public function getDueDateRange(): ?array
    {
        if (! $this->due_date_from && ! $this->due_date_to) {
            return null;
        }

        return [
            'from' => $this->due_date_from ? Carbon::parse($this->due_date_from) : null,
            'to' => $this->due_date_to ? Carbon::parse($this->due_date_to) : null,
        ];
    }

    /**
     * Get the sort configuration.
     */
    public function getSortConfig(): array
    {
        return [
            'by' => $this->sort_by ?? 'created_at',
            'direction' => $this->sort_direction ?? 'asc',
        ];
    }

    /**
     * Get the pagination configuration.
     */
    public function getPaginationConfig(): array
    {
        return [
            'per_page' => $this->per_page ?? 15,
            'page' => $this->page ?? 1,
        ];
    }

    /**
     * Get the filter array for database queries.
     */
    public function getFilterArray(): array
    {
        $filters = [];

        if ($this->status) {
            $filters['status'] = $this->status;
        }

        if ($this->priority) {
            $filters['priority'] = $this->priority;
        }

        if ($this->assigned_to) {
            $filters['assigned_to'] = $this->assigned_to;
        }

        if ($this->tags) {
            $filters['tags'] = $this->tags;
        }

        if ($this->due_date_from || $this->due_date_to) {
            $filters['due_date_range'] = $this->getDueDateRange();
        }

        if ($this->keyword) {
            $filters['keyword'] = $this->keyword;
        }

        return $filters;
    }

    /**
     * Check if any filters are applied.
     */
    public function hasFilters(): bool
    {
        return ! empty($this->getFilterArray());
    }

    /**
     * Get the search keyword.
     */
    public function getSearchKeyword(): ?string
    {
        return $this->keyword;
    }

    /**
     * Check if search is being performed.
     */
    public function isSearching(): bool
    {
        return ! empty($this->keyword);
    }
}
