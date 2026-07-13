<?php

declare(strict_types=1);

namespace App\Actions\WarehouseProduct;

use App\Services\WarehouseProduct\WarehouseProductService;

class BulkDeleteWarehouseProductsAction
{
    public function __construct(
        private readonly WarehouseProductService $warehouseProductService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): int
    {
        return $this->warehouseProductService->bulkDeleteWarehouseProducts($ids);
    }
}
