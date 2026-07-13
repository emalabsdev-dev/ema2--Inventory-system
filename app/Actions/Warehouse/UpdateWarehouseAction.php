<?php

declare(strict_types=1);

namespace App\Actions\Warehouse;

use App\Models\Warehouse;
use App\Services\Warehouse\WarehouseService;

class UpdateWarehouseAction
{
    public function __construct(
        private readonly WarehouseService $warehouseService,
    ) {}

    /** @param array<string, mixed> $data */
    public function execute(Warehouse $warehouse, array $data): Warehouse
    {
        return $this->warehouseService->saveWarehouse($warehouse, $data);
    }
}
