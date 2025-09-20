<?php

namespace App\Domains\TaskManagement\Models;

use App\Core\Enums\OperationType;
use App\Domains\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'operation_type',
        'changes',
    ];

    protected $casts = [
        'operation_type' => OperationType::class,
        'changes' => 'array',
    ];

    /**
     * Get the task that this log belongs to.
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user who performed the operation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
