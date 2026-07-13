<?php

declare(strict_types=1);

namespace App\Actions\WarehouseProduct;

use App\Models\WarehouseProduct;
use App\Services\WarehouseProduct\WarehouseProductService;

class DeleteWarehouseProductAction
{
    public function __construct(
        private readonly WarehouseProductService $warehouseProductService,
    ) {}

    public function execute(WarehouseProduct $warehouseProduct): void
    {
        $this->warehouseProductService->deleteWarehouseProduct($warehouseProduct);
    }
}
