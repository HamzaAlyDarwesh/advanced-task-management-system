<?php

namespace App\Domains\TaskManagement\Services;

use App\Domains\TaskManagement\Requests\TaskFilterRequest;

class TaskFilterBuilder
{
    /**
     * Build filters array from request.
     */
    public function buildFromRequest(TaskFilterRequest $request): array
    {
        $filters = [];

        // Status filter
        if ($request->has('status')) {
            $filters['status'] = $request->input('status');
        }

        // Priority filter
        if ($request->has('priority')) {
            $filters['priority'] = $request->input('priority');
        }

        // Assigned to filter
        if ($request->has('assigned_to')) {
            $filters['assigned_to'] = $request->input('assigned_to');
        }

        // Tags filter
        if ($request->has('tags')) {
            $filters['tags'] = $request->getTagIds();
        }

        // Due date range filter
        if ($request->has('due_date_range')) {
            $filters['due_date_range'] = $request->getDueDateRange();
        }

        // Search filter
        if ($request->has('keyword')) {
            $filters['keyword'] = $request->input('keyword');
        }

        return $filters;
    }
}
