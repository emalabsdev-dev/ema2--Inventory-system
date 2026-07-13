<?php

declare(strict_types=1);

namespace App\Actions\Purchase;

use App\Models\PurchaseOrder;
use App\Services\Purchase\PurchaseService;

class UpdatePurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseService $purchaseService,
    ) {}

    /** @param array<string, bool|float|int|string|null> $validated
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_cost: float}>|null  $items
     */
    public function execute(PurchaseOrder $purchaseOrder, array $validated, ?array $items, ?string $userId): PurchaseOrder
    {
        return $this->purchaseService->updatePurchaseOrder($purchaseOrder, $validated, $items, $userId);
    }
}
