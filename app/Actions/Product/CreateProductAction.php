<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use App\Services\Product\ProductService;

class CreateProductAction
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /** @param array<string, mixed> $data */
    public function execute(array $data): Product
    {
        return $this->productService->createProduct($data);
    }
}
