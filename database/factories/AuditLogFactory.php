<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AuditLog> */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $action = $this->faker->randomElement(['created', 'updated', 'deleted', 'login', 'payment_registered']);

        return [
            'user_id' => User::factory(),
            'event' => 'audit.'.$action,
            'module' => $this->faker->randomElement(['products', 'purchases', 'sales', 'inventory', 'accounts_receivable']),
            'model_type' => null,
            'model_id' => null,
            'action' => $action,
            'old_values' => ['status' => 'draft'],
            'new_values' => ['status' => 'active'],
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'url' => $this->faker->url(),
            'method' => $this->faker->randomElement(['GET', 'POST', 'PUT', 'DELETE']),
            'description' => $this->faker->sentence(),
        ];
    }
}
