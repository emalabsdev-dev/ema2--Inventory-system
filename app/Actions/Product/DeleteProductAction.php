<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Models\Product;
use App\Services\Product\ProductService;

class DeleteProductAction
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    public function execute(Product $product): void
    {
        $this->productService->deleteProduct($product);
    }
}
