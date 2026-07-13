<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\WarehouseStatusEnum;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        if (Warehouse::query()->exists()) {
            return;
        }

        Warehouse::factory()->create([
            'name' => 'Almacén Principal',
            'code' => 'WH-MAIN',
            'city' => 'Lima',
            'country' => 'Perú',
            'manager' => 'Administrador',
            'status' => WarehouseStatusEnum::ACTIVE->value,
            'is_main' => true,
        ]);

        Warehouse::factory()->count(7)->create();
    }
}
