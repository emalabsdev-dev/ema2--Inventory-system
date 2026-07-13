<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Services\Product\ProductService;

class ImportProductsAction
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /** @param array<int, array{sku: string, name: string, price?: float, unit?: string, status?: string}> $products */
    public function execute(array $products): int
    {
        return $this->productService->importProducts($products);
    }
}
