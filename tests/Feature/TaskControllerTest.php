<?php

namespace Tests\Feature;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Core\Enums\UserRole;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\TagManagement\Models\Tag;
use App\Domains\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;
    protected User $admin;
    protected string $token;
    protected string $adminToken;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create(['role' => UserRole::USER]);
        $this->admin = User::factory()->create(['role' => UserRole::ADMIN]);
        
        $this->token = JWTAuth::fromUser($this->user);
        $this->adminToken = JWTAuth::fromUser($this->admin);
    }

    #[Test]
    public function it_can_list_tasks_with_filters()
    {
        // Create test tasks
        Task::factory()->create([
            'title' => 'High Priority Task',
            'priority' => TaskPriority::HIGH,
            'status' => TaskStatus::PENDING,
            'assigned_to' => $this->user->id
        ]);

        Task::factory()->create([
            'title' => 'Low Priority Task',
            'priority' => TaskPriority::LOW,
            'status' => TaskStatus::COMPLETED,
            'assigned_to' => $this->user->id
        ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?priority=high&status=pending');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'data' => [
                        '*' => ['id', 'title', 'priority', 'status', 'assigned_user']
                    ],
                    'meta' => [
                        'total',
                        'count',
                        'per_page',
                        'current_page',
                        'total_pages'
                    ],
                    'links' => [
                        'first',
                        'last',
                        'prev',
                        'next'
                    ]
                ]
            ]);

        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals('High Priority Task', $response->json('data.data.0.title'));
    }

    #[Test]
    public function it_can_create_task()
    {
        $taskData = [
            'title' => 'New Task',
            'description' => 'Task description',
            'priority' => 'high',
            'status' => 'pending',
            'due_date' => now()->addDays(7)->toDateString()
        ];

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['id', 'title', 'description', 'priority', 'status']
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
            'assigned_to' => $this->user->id
        ]);
    }

    #[Test]
    public function it_can_show_task()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['id', 'title', 'assigned_user', 'tags', 'task_logs']
            ]);
    }

    #[Test]
    public function it_can_update_task()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $updateData = [
            'title' => 'Updated Task',
            'description' => 'Updated description',
            'priority' => 'medium'
        ];

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task',
            'priority' => TaskPriority::MEDIUM
        ]);
    }

    #[Test]
    public function it_can_soft_delete_task()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    #[Test]
    public function it_can_restore_soft_deleted_task()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $task->delete(); // Soft delete

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->patchJson("/api/tasks/{$task->id}/restore");

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'deleted_at' => null
        ]);
    }

    #[Test]
    public function it_can_toggle_task_status()
    {
        $task = Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'assigned_to' => $this->user->id
        ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->patchJson("/api/tasks/{$task->id}/toggle-status");

        $response->assertStatus(200);

        $task->refresh();
        $this->assertEquals(TaskStatus::IN_PROGRESS, $task->status);
    }

    #[Test]
    public function it_can_get_task_logs()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        
        // Create some task logs
        TaskLog::factory()->create(['task_id' => $task->id, 'user_id' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks/{$task->id}/logs");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => ['id', 'operation_type', 'changes', 'user']
                ]
            ]);
    }

    #[Test]
    public function it_enforces_authorization_for_regular_users()
    {
        $otherUser = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create(['assigned_to' => $otherUser->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(403);
    }

    #[Test]
    public function admin_can_access_all_tasks()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->adminToken])
            ->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);
    }

    #[Test]
    public function it_validates_task_creation_data()
    {
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->postJson('/api/tasks', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    #[Test]
    public function it_handles_optimistic_locking()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $originalVersion = $task->version;

        // Simulate concurrent update
        $task->update(['title' => 'Updated by another process']);
        $task->increment('version');

        $updateData = [
            'title' => 'My Update',
            'version' => $originalVersion // Using old version
        ];

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(500); // Conflict due to version mismatch (Laravel converts to 500)
    }
}
