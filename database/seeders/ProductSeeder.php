<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        if (Category::query()->doesntExist() || Product::query()->exists()) {
            return;
        }

        Product::factory()->count(24)->create();
    }
}
