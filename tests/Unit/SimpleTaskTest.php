<?php

namespace Tests\Unit;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Core\Enums\UserRole;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SimpleTaskTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_task_without_factory()
    {
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->password = bcrypt('password');
        $user->role = UserRole::USER;
        $user->save();

        $task = new Task();
        $task->title = 'Test Task';
        $task->description = 'Test Description';
        $task->status = TaskStatus::PENDING;
        $task->priority = TaskPriority::HIGH;
        $task->assigned_to = $user->id;
        $task->version = 1;
        $task->save();

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::HIGH
        ]);
    }

    #[Test]
    public function it_can_toggle_status()
    {
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->password = bcrypt('password');
        $user->role = UserRole::USER;
        $user->save();

        $task = new Task();
        $task->title = 'Test Task';
        $task->status = TaskStatus::PENDING;
        $task->assigned_to = $user->id;
        $task->version = 1;
        $task->save();

        $task->toggleStatus();

        $this->assertEquals(TaskStatus::IN_PROGRESS, $task->status);
        $this->assertEquals(2, $task->version);
    }

    #[Test]
    public function it_can_detect_overdue_tasks()
    {
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->password = bcrypt('password');
        $user->role = UserRole::USER;
        $user->save();

        $overdueTask = new Task();
        $overdueTask->title = 'Overdue Task';
        $overdueTask->status = TaskStatus::PENDING;
        $overdueTask->due_date = now()->subDays(1);
        $overdueTask->assigned_to = $user->id;
        $overdueTask->version = 1;
        $overdueTask->save();

        $completedTask = new Task();
        $completedTask->title = 'Completed Task';
        $completedTask->status = TaskStatus::COMPLETED;
        $completedTask->due_date = now()->subDays(1);
        $completedTask->assigned_to = $user->id;
        $completedTask->version = 1;
        $completedTask->save();

        $this->assertTrue($overdueTask->isOverdue());
        $this->assertFalse($completedTask->isOverdue());
    }

    #[Test]
    public function it_supports_soft_deletes()
    {
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->password = bcrypt('password');
        $user->role = UserRole::USER;
        $user->save();

        $task = new Task();
        $task->title = 'Test Task';
        $task->assigned_to = $user->id;
        $task->version = 1;
        $task->save();

        $taskId = $task->id;
        $task->delete();

        $this->assertSoftDeleted('tasks', ['id' => $taskId]);
        $this->assertNull(Task::find($taskId));
        $this->assertNotNull(Task::withTrashed()->find($taskId));
    }

    #[Test]
    public function it_increments_version_on_update()
    {
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'test@example.com';
        $user->password = bcrypt('password');
        $user->role = UserRole::USER;
        $user->save();

        $task = new Task();
        $task->title = 'Test Task';
        $task->assigned_to = $user->id;
        $task->version = 1;
        $task->save();

        $originalVersion = $task->version;
        $task->update(['title' => 'Updated Title']);

        $this->assertEquals($originalVersion + 1, $task->fresh()->version);
    }
}
