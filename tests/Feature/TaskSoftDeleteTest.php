<?php

namespace Tests\Feature;

use App\Core\Enums\UserRole;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class TaskSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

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
    public function it_can_soft_delete_task()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    #[Test]
    public function it_creates_audit_log_on_soft_delete()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);

        $this->assertDatabaseHas('task_logs', [
            'task_id' => $task->id,
            'user_id' => $this->user->id,
            'operation_type' => 'delete'
        ]);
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
    public function it_creates_audit_log_on_restore()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $task->delete(); // Soft delete

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->patchJson("/api/tasks/{$task->id}/restore");

        $response->assertStatus(200);

        $this->assertDatabaseHas('task_logs', [
            'task_id' => $task->id,
            'user_id' => $this->user->id,
            'operation_type' => 'restore'
        ]);
    }

    #[Test]
    public function soft_deleted_tasks_are_not_visible_in_list()
    {
        $activeTask = Task::factory()->create(['assigned_to' => $this->user->id]);
        $deletedTask = Task::factory()->create(['assigned_to' => $this->user->id]);
        $deletedTask->delete();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals($activeTask->id, $response->json('data.data.0.id'));
    }

    #[Test]
    public function soft_deleted_tasks_cannot_be_accessed_directly()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $task->delete();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(404);
    }

    #[Test]
    public function soft_deleted_tasks_cannot_be_updated()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $task->delete();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->putJson("/api/tasks/{$task->id}", ['title' => 'Updated Title']);

        $response->assertStatus(404);
    }

    #[Test]
    public function soft_deleted_tasks_cannot_be_deleted_again()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $task->delete();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(404);
    }

    #[Test]
    public function it_enforces_authorization_for_restore()
    {
        $otherUser = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create(['assigned_to' => $otherUser->id]);
        $task->delete();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->patchJson("/api/tasks/{$task->id}/restore");

        $response->assertStatus(403);
    }

    #[Test]
    public function admin_can_restore_any_task()
    {
        $otherUser = User::factory()->create(['role' => UserRole::USER]);
        $task = Task::factory()->create(['assigned_to' => $otherUser->id]);
        $task->delete();

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->adminToken])
            ->patchJson("/api/tasks/{$task->id}/restore");

        $response->assertStatus(200);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'deleted_at' => null
        ]);
    }

    #[Test]
    public function it_preserves_relationships_after_restore()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);
        $tag = \App\Domains\TagManagement\Models\Tag::factory()->create();
        $task->tags()->attach($tag->id);

        $task->delete();
        $task->restore();

        $restoredTask = Task::find($task->id);
        $this->assertCount(1, $restoredTask->tags);
        $this->assertEquals($tag->id, $restoredTask->tags->first()->id);
    }

    #[Test]
    public function it_handles_restore_of_non_existent_task()
    {
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->patchJson('/api/tasks/999/restore');

        $response->assertStatus(404);
    }

    #[Test]
    public function it_handles_restore_of_already_active_task()
    {
        $task = Task::factory()->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->patchJson("/api/tasks/{$task->id}/restore");

        $response->assertStatus(500); // 500 because generic Exception is thrown
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'deleted_at' => null
        ]);
    }
}
