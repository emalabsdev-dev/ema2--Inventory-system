<?php

declare(strict_types=1);

namespace App\Actions\WarehouseProduct;

use App\Models\WarehouseProduct;
use App\Services\WarehouseProduct\WarehouseProductService;

class RestoreWarehouseProductAction
{
    public function __construct(
        private readonly WarehouseProductService $warehouseProductService,
    ) {}

    public function execute(string $id): ?WarehouseProduct
    {
        return $this->warehouseProductService->restoreWarehouseProduct($id);
    }
}
