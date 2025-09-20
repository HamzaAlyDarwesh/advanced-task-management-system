<?php

namespace Database\Factories\Domains\TaskManagement\Models;

use App\Core\Enums\OperationType;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\TaskManagement\Models\TaskLog;
use App\Domains\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\TaskManagement\Models\TaskLog>
 */
class TaskLogFactory extends Factory
{
    protected $model = TaskLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'operation_type' => $this->faker->randomElement(OperationType::cases()),
            'changes' => [
                'field' => $this->faker->word(),
                'old_value' => $this->faker->word(),
                'new_value' => $this->faker->word(),
            ],
        ];
    }

    /**
     * Indicate that the log is for task creation.
     */
    public function created(): static
    {
        return $this->state(fn (array $attributes) => [
            'operation_type' => OperationType::CREATE,
            'changes' => [
                'created' => [
                    'title' => $this->faker->sentence(),
                    'description' => $this->faker->paragraph(),
                ],
            ],
        ]);
    }

    /**
     * Indicate that the log is for task update.
     */
    public function updated(): static
    {
        return $this->state(fn (array $attributes) => [
            'operation_type' => OperationType::UPDATE,
            'changes' => [
                'title' => [
                    'old' => $this->faker->sentence(),
                    'new' => $this->faker->sentence(),
                ],
            ],
        ]);
    }

    /**
     * Indicate that the log is for task deletion.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'operation_type' => OperationType::DELETE,
            'changes' => [
                'deleted_at' => now()->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Indicate that the log is for task restoration.
     */
    public function restored(): static
    {
        return $this->state(fn (array $attributes) => [
            'operation_type' => OperationType::RESTORE,
            'changes' => [
                'restored_at' => now()->toDateTimeString(),
            ],
        ]);
    }
}
