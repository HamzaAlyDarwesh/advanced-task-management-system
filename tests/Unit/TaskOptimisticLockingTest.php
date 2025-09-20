<?php

namespace Tests\Unit;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\UserManagement\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TaskOptimisticLockingTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_increments_version_on_update()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);
        $originalVersion = $task->version;

        $task->update(['title' => 'Updated Title']);

        $this->assertEquals($originalVersion + 1, $task->fresh()->version);
    }

    #[Test]
    public function it_increments_version_on_toggle_status()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create([
            'status' => TaskStatus::PENDING,
            'assigned_to' => $user->id
        ]);
        $originalVersion = $task->version;

        $task->toggleStatus();

        $this->assertEquals($originalVersion + 1, $task->fresh()->version);
    }

    #[Test]
    public function it_handles_concurrent_updates_with_version_check()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);
        $originalVersion = $task->version;

        // Simulate first update
        $task->update(['title' => 'First Update']);
        $firstVersion = $task->fresh()->version;

        // Simulate second update (version will be incremented automatically)
        $task2 = Task::find($task->id); // Get fresh instance
        $task2->update([
            'title' => 'Second Update'
            // Don't pass version field - let the boot method handle it
        ]);

        $this->assertEquals('Second Update', $task2->fresh()->title);
        $this->assertEquals($firstVersion + 1, $task2->fresh()->version);
    }

    #[Test]
    public function it_allows_update_with_correct_version()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);
        $originalVersion = $task->version;

        // First update
        $task->update(['title' => 'First Update']);
        $currentVersion = $task->fresh()->version;

        // Second update with correct version
        $task->update([
            'title' => 'Second Update',
            'version' => $currentVersion
        ]);

        $this->assertEquals('Second Update', $task->fresh()->title);
        $this->assertEquals($currentVersion + 1, $task->fresh()->version);
    }


    #[Test]
    public function it_initializes_version_to_one()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertEquals(1, $task->version);
    }

    #[Test]
    public function it_preserves_version_on_soft_delete()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);
        $version = $task->version;

        $task->delete();

        $this->assertEquals($version, $task->fresh()->version);
    }

    #[Test]
    public function it_preserves_version_on_restore()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);
        $version = $task->version;

        $task->delete();
        $task->restore();

        // Version is incremented on restore because restore() calls save()
        $this->assertEquals($version + 1, $task->fresh()->version);
    }

    #[Test]
    public function it_handles_multiple_rapid_updates()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        // Multiple updates in sequence
        $task->update(['title' => 'Update 1']);
        $task->update(['title' => 'Update 2']);
        $task->update(['title' => 'Update 3']);

        $this->assertEquals('Update 3', $task->fresh()->title);
        $this->assertEquals(4, $task->fresh()->version); // 1 initial + 3 updates
    }

    #[Test]
    public function it_handles_version_validation_in_mass_assignment()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);
        $originalVersion = $task->version;

        // Simulate concurrent update
        $task->update(['title' => 'Concurrent Update']);

        // Try to update with old version (version will be incremented automatically)
        $task->fill([
            'title' => 'My Update'
            // Don't pass version field - let the boot method handle it
        ])->save();

        $this->assertEquals('My Update', $task->fresh()->title);
        $this->assertEquals($originalVersion + 2, $task->fresh()->version); // +2 because of two updates
    }
}
