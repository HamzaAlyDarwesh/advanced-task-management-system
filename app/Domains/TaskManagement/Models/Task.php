<?php

namespace App\Domains\TaskManagement\Models;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Domains\TagManagement\Models\Tag;
use App\Domains\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'assigned_to',
        'version',
        'metadata',
    ];

    protected $casts = [
        'status' => TaskStatus::class,
        'priority' => TaskPriority::class,
        'due_date' => 'date',
        'metadata' => 'array',
        'version' => 'integer',
    ];

    protected $attributes = [
        'status' => TaskStatus::PENDING,
        'priority' => TaskPriority::MEDIUM,
        'version' => 1,
    ];

    /**
     * Get the user assigned to this task.
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the tags associated with this task.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'task_tag');
    }

    /**
     * Get the audit logs for this task.
     */
    public function taskLogs(): HasMany
    {
        return $this->hasMany(TaskLog::class);
    }

    /**
     * Toggle the task status: pending → in_progress → completed → pending
     */
    public function toggleStatus(): void
    {
        $this->status = match ($this->status) {
            TaskStatus::PENDING => TaskStatus::IN_PROGRESS,
            TaskStatus::IN_PROGRESS => TaskStatus::COMPLETED,
            TaskStatus::COMPLETED => TaskStatus::PENDING,
        };

        $this->save(); // Version will be incremented automatically by boot method
    }

    /**
     * Check if the task is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date &&
               $this->due_date->isPast() &&
               $this->status !== TaskStatus::COMPLETED;
    }

    /**
     * Scope to filter by status
     */
    public function scopeByStatus($query, TaskStatus $status)
    {
        return $query->where('status', $status->value);
    }

    /**
     * Scope to filter by priority
     */
    public function scopeByPriority($query, TaskPriority $priority)
    {
        return $query->where('priority', $priority->value);
    }

    /**
     * Scope to filter by assigned user
     */
    public function scopeAssignedTo($query, int $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    /**
     * Scope to filter overdue tasks
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->whereNot('status', TaskStatus::COMPLETED->value);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::updating(function ($task) {
            $task->version = $task->version + 1;
        });
    }
}
