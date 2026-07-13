<?php

declare(strict_types=1);

namespace App\Actions\Purchase;

use App\Models\PurchaseOrder;
use App\Services\Purchase\PurchaseService;

class ReceivePurchaseAction
{
    public function __construct(
        private readonly PurchaseService $purchaseService,
    ) {}

    /** @param array<int, array{purchase_order_item_id: string, received_quantity: int}> $items */
    public function execute(string $id, array $items, string $userId): PurchaseOrder
    {
        return $this->purchaseService->receivePurchase($id, $items, $userId);
    }
}
