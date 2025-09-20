<?php

namespace Tests\Feature;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Core\Enums\UserRole;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TagManagement\Models\Tag;
use App\Domains\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class TaskFilteringTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create(['role' => UserRole::USER]);
        $this->token = JWTAuth::fromUser($this->user);
    }

    #[Test]
    public function it_can_filter_tasks_by_status()
    {
        Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'assigned_to' => $this->user->id
        ]);

        Task::factory()->create([
            'status' => TaskStatus::COMPLETED,
            'assigned_to' => $this->user->id
        ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?status=pending');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals('pending', $response->json('data.data.0.status'));
    }

    #[Test]
    public function it_can_filter_tasks_by_priority()
    {
        Task::factory()->create([
            'priority' => TaskPriority::HIGH,
            'assigned_to' => $this->user->id
        ]);

        Task::factory()->create([
            'priority' => TaskPriority::LOW,
            'assigned_to' => $this->user->id
        ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?priority=high');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals('high', $response->json('data.data.0.priority'));
    }

    #[Test]
    public function it_can_filter_tasks_by_assigned_user()
    {
        $otherUser = User::factory()->create();
        
        Task::factory()->create(['assigned_to' => $this->user->id]);
        Task::factory()->create(['assigned_to' => $otherUser->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks?assigned_to={$this->user->id}");

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals($this->user->id, $response->json('data.data.0.assigned_user.id'));
    }

    #[Test]
    public function it_can_filter_tasks_by_tags()
    {
        $tag1 = Tag::factory()->create(['name' => 'urgent']);
        $tag2 = Tag::factory()->create(['name' => 'bug']);

        $task1 = Task::factory()->create(['assigned_to' => $this->user->id]);
        $task2 = Task::factory()->create(['assigned_to' => $this->user->id]);

        $task1->tags()->attach($tag1->id);
        $task2->tags()->attach($tag2->id);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks?tags={$tag1->id}");

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals($task1->id, $response->json('data.data.0.id'));
    }

    #[Test]
    public function it_can_filter_tasks_by_due_date_range()
    {
        $today = now();
        
        // Create tasks with specific due dates
        $task1 = Task::factory()->create([
            'due_date' => $today->copy()->addDays(1),
            'assigned_to' => $this->user->id
        ]);

        $task2 = Task::factory()->create([
            'due_date' => $today->copy()->addDays(5),
            'assigned_to' => $this->user->id
        ]);

        $task3 = Task::factory()->create([
            'due_date' => $today->copy()->addDays(10),
            'assigned_to' => $this->user->id
        ]);

        // Set date range to include first two tasks (days 1 and 5) but not the third (day 10)
        $fromDate = $today->copy()->subDays(1)->format('Y-m-d');
        $toDate = $today->copy()->addDays(7)->format('Y-m-d');
        $dueDateRange = "{$fromDate},{$toDate}";

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks?due_date_range={$dueDateRange}");

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data.data'));
    }

    #[Test]
    public function it_can_search_tasks_by_keyword()
    {
        Task::factory()->create([
            'title' => 'Important Meeting',
            'description' => 'Discuss project requirements',
            'assigned_to' => $this->user->id
        ]);

        Task::factory()->create([
            'title' => 'Code Review',
            'description' => 'Review important changes',
            'assigned_to' => $this->user->id
        ]);

        Task::factory()->create([
            'title' => 'Documentation',
            'description' => 'Update user manual',
            'assigned_to' => $this->user->id
        ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?keyword=important');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data.data'));
    }

    #[Test]
    public function it_can_sort_tasks()
    {
        Task::factory()->create([
            'title' => 'Z Task',
            'created_at' => now()->subDays(2),
            'assigned_to' => $this->user->id
        ]);

        Task::factory()->create([
            'title' => 'A Task',
            'created_at' => now()->subDays(1),
            'assigned_to' => $this->user->id
        ]);

        // Sort by title ascending
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?sort_by=title&sort_direction=asc');

        $response->assertStatus(200);
        $tasks = $response->json('data.data');
        $this->assertEquals('A Task', $tasks[0]['title']);
        $this->assertEquals('Z Task', $tasks[1]['title']);

        // Sort by created_at descending
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?sort_by=created_at&sort_direction=desc');

        $response->assertStatus(200);
        $tasks = $response->json('data.data');
        $this->assertEquals('A Task', $tasks[0]['title']); // More recent
        $this->assertEquals('Z Task', $tasks[1]['title']); // Older
    }

    #[Test]
    public function it_can_paginate_tasks()
    {
        // Create 25 tasks
        Task::factory()->count(25)->create(['assigned_to' => $this->user->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks?per_page=10&page=1');

        $response->assertStatus(200);
        $this->assertCount(10, $response->json('data.data'));
        $this->assertEquals(25, $response->json('data.meta.total'));
        $this->assertEquals(3, $response->json('data.meta.total_pages'));
    }

    #[Test]
    public function it_combines_multiple_filters()
    {
        $tag = Tag::factory()->create();
        
        $task1 = Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::HIGH,
            'assigned_to' => $this->user->id
        ]);
        $task1->tags()->attach($tag->id);

        $task2 = Task::factory()->create([
            'status' => TaskStatus::COMPLETED,
            'priority' => TaskPriority::HIGH,
            'assigned_to' => $this->user->id
        ]);
        $task2->tags()->attach($tag->id);

        $task3 = Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'priority' => TaskPriority::LOW,
            'assigned_to' => $this->user->id
        ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson("/api/tasks?status=pending&priority=high&tags={$tag->id}");

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals($task1->id, $response->json('data.data.0.id'));
    }

    #[Test]
    public function it_enforces_user_scope_for_regular_users()
    {
        $otherUser = User::factory()->create();
        
        Task::factory()->create(['assigned_to' => $this->user->id]);
        Task::factory()->create(['assigned_to' => $otherUser->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $this->token])
            ->getJson('/api/tasks');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data.data'));
        $this->assertEquals($this->user->id, $response->json('data.data.0.assigned_user.id'));
    }

    #[Test]
    public function admin_can_see_all_tasks()
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $adminToken = JWTAuth::fromUser($admin);
        
        $otherUser = User::factory()->create();
        
        Task::factory()->create(['assigned_to' => $this->user->id]);
        Task::factory()->create(['assigned_to' => $otherUser->id]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $adminToken])
            ->getJson('/api/tasks');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data.data'));
    }
}
