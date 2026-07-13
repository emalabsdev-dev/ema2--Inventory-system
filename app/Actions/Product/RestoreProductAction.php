<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use App\Services\Product\ProductService;

class RestoreProductAction
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    public function execute(string $id): Product
    {
        return $this->productService->restoreProduct($id);
    }
}
