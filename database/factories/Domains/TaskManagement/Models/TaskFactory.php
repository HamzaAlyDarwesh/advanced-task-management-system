<?php

namespace Database\Factories\Domains\TaskManagement\Models;

use App\Core\Enums\TaskPriority;
use App\Core\Enums\TaskStatus;
use App\Domains\TaskManagement\Models\Task;
use App\Domains\UserManagement\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\TaskManagement\Models\Task>
 */
class TaskFactory extends Factory
{
    protected $model = Task::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement(TaskStatus::cases()),
            'priority' => $this->faker->randomElement(TaskPriority::cases()),
            'due_date' => $this->faker->optional(0.7)->dateTimeBetween('now', '+30 days'),
            'assigned_to' => User::factory(),
            'version' => 1,
            'metadata' => $this->faker->optional(0.3)->randomElements([
                'project' => $this->faker->word(),
                'client' => $this->faker->company(),
                'department' => $this->faker->randomElement(['IT', 'HR', 'Finance', 'Marketing']),
                'urgency' => $this->faker->randomElement(['low', 'medium', 'high']),
            ]),
        ];
    }

    /**
     * Indicate that the task is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::PENDING,
        ]);
    }

    /**
     * Indicate that the task is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::IN_PROGRESS,
        ]);
    }

    /**
     * Indicate that the task is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TaskStatus::COMPLETED,
        ]);
    }

    /**
     * Indicate that the task is high priority.
     */
    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => TaskPriority::HIGH,
        ]);
    }

    /**
     * Indicate that the task is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'due_date' => $this->faker->dateTimeBetween('-30 days', '-1 day'),
            'status' => TaskStatus::PENDING,
        ]);
    }
}
