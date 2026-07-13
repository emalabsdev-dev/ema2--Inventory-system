<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Services\Product\ProductService;

class BulkDeleteProductsAction
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->productService->bulkDeleteProducts($ids);
    }
}
