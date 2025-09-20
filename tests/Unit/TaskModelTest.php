<?php

namespace Tests\Unit;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Core\Enums\UserRole;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TagManagement\Models\Tag;
use App\Domains\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TaskModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_create_task()
    {
        $user = User::factory()->create();
        
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::HIGH,
            'assigned_to' => $user->id,
            'due_date' => now()->addDays(7)
        ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::HIGH
        ]);
    }

    #[Test]
    public function it_has_correct_casts()
    {
        $task = Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::HIGH,
            'metadata' => ['key' => 'value']
        ]);

        $this->assertInstanceOf(TaskStatus::class, $task->status);
        $this->assertInstanceOf(TaskPriority::class, $task->priority);
        $this->assertIsArray($task->metadata);
        $this->assertEquals('value', $task->metadata['key']);
    }

    #[Test]
    public function it_belongs_to_assigned_user()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertInstanceOf(User::class, $task->assignedUser);
        $this->assertEquals($user->id, $task->assignedUser->id);
    }

    #[Test]
    public function it_has_many_tags()
    {
        $task = Task::factory()->create();
        $tag1 = Tag::factory()->create();
        $tag2 = Tag::factory()->create();

        $task->tags()->attach([$tag1->id, $tag2->id]);

        $this->assertCount(2, $task->tags);
        $this->assertTrue($task->tags->contains($tag1));
        $this->assertTrue($task->tags->contains($tag2));
    }

    #[Test]
    public function it_has_many_task_logs()
    {
        $task = Task::factory()->create();
        $user = User::factory()->create();

        $task->taskLogs()->create([
            'user_id' => $user->id,
            'operation_type' => 'create',
            'changes' => ['title' => 'Test Task']
        ]);

        $this->assertCount(1, $task->taskLogs);
    }

    #[Test]
    public function it_can_toggle_status()
    {
        $task = Task::factory()->create(['status' => TaskStatus::PENDING]);
        $originalVersion = $task->version;

        $task->toggleStatus();

        $this->assertEquals(TaskStatus::IN_PROGRESS, $task->status);
        $this->assertEquals($originalVersion + 1, $task->version);
    }

    #[Test]
    public function it_cycles_status_correctly()
    {
        $task = Task::factory()->create(['status' => TaskStatus::PENDING]);

        // PENDING -> IN_PROGRESS
        $task->toggleStatus();
        $this->assertEquals(TaskStatus::IN_PROGRESS, $task->status);

        // IN_PROGRESS -> COMPLETED
        $task->toggleStatus();
        $this->assertEquals(TaskStatus::COMPLETED, $task->status);

        // COMPLETED -> PENDING (cycle back)
        $task->toggleStatus();
        $this->assertEquals(TaskStatus::PENDING, $task->status);
    }

    #[Test]
    public function it_can_detect_overdue_tasks()
    {
        $overdueTask = Task::factory()->create([
            'due_date' => now()->subDays(1),
            'status' => TaskStatus::PENDING
        ]);

        $completedTask = Task::factory()->create([
            'due_date' => now()->subDays(1),
            'status' => TaskStatus::COMPLETED
        ]);

        $futureTask = Task::factory()->create([
            'due_date' => now()->addDays(1),
            'status' => TaskStatus::PENDING
        ]);

        $this->assertTrue($overdueTask->isOverdue());
        $this->assertFalse($completedTask->isOverdue());
        $this->assertFalse($futureTask->isOverdue());
    }

    #[Test]
    public function it_has_query_scopes()
    {
        $user = User::factory()->create();
        $pendingTask = Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::HIGH,
            'assigned_to' => $user->id
        ]);

        $completedTask = Task::factory()->create([
            'status' => TaskStatus::COMPLETED,
            'priority' => TaskPriority::LOW,
            'assigned_to' => $user->id
        ]);

        // Status scope
        $this->assertCount(1, Task::byStatus(TaskStatus::PENDING)->get());
        $this->assertTrue(Task::byStatus(TaskStatus::PENDING)->get()->contains($pendingTask));

        // Priority scope
        $this->assertCount(1, Task::byPriority(TaskPriority::HIGH)->get());
        $this->assertTrue(Task::byPriority(TaskPriority::HIGH)->get()->contains($pendingTask));

        // Assigned to scope
        $this->assertCount(2, Task::assignedTo($user->id)->get());
        $this->assertTrue(Task::assignedTo($user->id)->get()->contains($pendingTask));

        // Overdue scope
        $overdueTask = Task::factory()->create([
            'due_date' => now()->subDays(1),
            'status' => TaskStatus::PENDING
        ]);

        $this->assertCount(1, Task::overdue()->get());
        $this->assertTrue(Task::overdue()->get()->contains($overdueTask));
    }

    #[Test]
    public function it_supports_soft_deletes()
    {
        $task = Task::factory()->create();
        $taskId = $task->id;

        $task->delete();

        $this->assertSoftDeleted('tasks', ['id' => $taskId]);
        $this->assertNull(Task::find($taskId));
        $this->assertNotNull(Task::withTrashed()->find($taskId));
    }

    #[Test]
    public function it_increments_version_on_update()
    {
        $task = Task::factory()->create();
        $originalVersion = $task->version;

        $task->update(['title' => 'Updated Title']);

        $this->assertEquals($originalVersion + 1, $task->fresh()->version);
    }

    #[Test]
    public function it_handles_metadata_correctly()
    {
        $metadata = ['project' => 'Test Project', 'client' => 'Test Client'];
        
        $task = Task::factory()->create(['metadata' => $metadata]);

        $this->assertEquals($metadata, $task->metadata);
        $this->assertEquals('Test Project', $task->metadata['project']);
    }
}
