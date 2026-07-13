<?php

declare(strict_types=1);

namespace App\Actions\SupplierReturn;

use App\Models\SupplierReturn;
use App\Services\SupplierReturn\SupplierReturnService;

class CreateSupplierReturnAction
{
    public function __construct(
        private readonly SupplierReturnService $service,
    ) {}

    /** @param array<string, mixed> $validated
     * @param  array<int, array{purchase_order_item_id: string, product_id: string, quantity: int, reason?: string|null}>  $items
     */
    public function execute(array $validated, array $items, ?string $userId): SupplierReturn
    {
        return $this->service->createReturn($validated, $items, $userId);
    }
}
