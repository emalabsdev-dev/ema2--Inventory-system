<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Notification> */
class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $category = $this->faker->randomElement(NotificationCategoryEnum::cases());
        $level = $this->faker->randomElement(NotificationLevelEnum::cases());

        return [
            'user_id' => User::factory(),
            'type' => $category->value.'.'.$this->faker->randomElement(['created', 'completed', 'alert', 'reminder']),
            'category' => $category,
            'level' => $level,
            'title' => $this->faker->sentence(4),
            'message' => $this->faker->paragraph(),
            'data' => ['key' => $this->faker->word(), 'value' => $this->faker->randomNumber()],
            'icon' => $this->faker->randomElement(['bell', 'shopping-cart', 'package', 'alert-triangle', 'check-circle']),
            'action_url' => $this->faker->url(),
            'is_read' => false,
            'read_at' => null,
        ];
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
            'read_at' => now()->subMinutes($this->faker->randomNumber(2)),
        ]);
    }

    public function ofCategory(NotificationCategoryEnum $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => $category,
            'type' => $category->value.'.'.$this->faker->randomElement(['created', 'completed', 'alert']),
        ]);
    }
}
