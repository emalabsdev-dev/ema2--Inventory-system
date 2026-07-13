<?php

declare(strict_types=1);

namespace App\Actions\WarehouseProduct;

use App\Models\WarehouseProduct;
use App\Services\WarehouseProduct\WarehouseProductService;

class UpdateWarehouseProductAction
{
    public function __construct(
        private readonly WarehouseProductService $warehouseProductService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $data */
    public function execute(WarehouseProduct $warehouseProduct, array $data): WarehouseProduct
    {
        return $this->warehouseProductService->saveStock($warehouseProduct, $data);
    }
}
