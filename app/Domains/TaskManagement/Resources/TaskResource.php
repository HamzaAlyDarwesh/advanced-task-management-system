<?php

namespace App\Domains\TaskManagement\Resources;

use App\Domains\TagManagement\Resources\TagResource;
use App\Domains\UserManagement\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status->value,
            'priority' => $this->priority->value,
            'due_date' => $this->due_date?->format('Y-m-d'),
            'version' => $this->version,
            'metadata' => $this->metadata,
            'is_overdue' => $this->isOverdue(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),

            // Relationships
            'assigned_user' => new UserResource($this->whenLoaded('assignedUser')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'task_logs' => TaskLogResource::collection($this->whenLoaded('taskLogs')),

            // Additional computed fields
            'status_label' => ucfirst(str_replace('_', ' ', $this->status->value)),
            'priority_label' => ucfirst($this->priority->value),
        ];
    }
}
