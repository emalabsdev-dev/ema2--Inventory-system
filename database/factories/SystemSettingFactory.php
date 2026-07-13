<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\SystemSettingGroupEnum;
use App\Enums\SystemSettingTypeEnum;
use App\Models\SystemSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SystemSetting> */
class SystemSettingFactory extends Factory
{
    protected $model = SystemSetting::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $group = fake()->randomElement(SystemSettingGroupEnum::cases())->value;
        $type = fake()->randomElement(SystemSettingTypeEnum::cases())->value;

        return [
            'group' => $group,
            'key' => fake()->unique()->slug(2),
            'value' => ['value' => $this->valueFor($type)],
            'type' => $type,
            'description' => fake()->sentence(),
            'is_public' => fake()->boolean(30),
        ];
    }

    private function valueFor(string $type): mixed
    {
        return match ($type) {
            'integer' => fake()->numberBetween(1, 100),
            'decimal' => fake()->randomFloat(2, 1, 100),
            'boolean' => fake()->boolean(),
            'json' => ['enabled' => true, 'limit' => fake()->numberBetween(1, 20)],
            'date' => fake()->date(),
            'time' => fake()->time('H:i'),
            'email' => fake()->companyEmail(),
            'url' => fake()->url(),
            default => fake()->words(3, true),
        };
    }
}
