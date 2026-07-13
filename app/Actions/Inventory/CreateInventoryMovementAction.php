<?php

declare(strict_types=1);

namespace App\Actions\Inventory;

use App\Models\InventoryMovement;
use App\Services\Inventory\InventoryService;

class CreateInventoryMovementAction
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $data */
    public function execute(array $data, string $userId): InventoryMovement
    {
        return $this->inventoryService->createMovement($data, $userId);
    }
}
