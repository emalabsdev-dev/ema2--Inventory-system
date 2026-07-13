<?php

declare(strict_types=1);

namespace App\Actions\CustomerReturn;

use App\Models\CustomerReturn;
use App\Services\CustomerReturn\CustomerReturnService;

class UpdateCustomerReturnAction
{
    public function __construct(
        private readonly CustomerReturnService $customerReturnService,
    ) {}

    /** @param array<string, mixed> $validated
     * @param  array<int, array{sale_item_id: string, product_id: string, quantity: int, reason?: string|null}>|null  $items
     */
    public function execute(CustomerReturn $customerReturn, array $validated, ?array $items, ?string $userId): CustomerReturn
    {
        return $this->customerReturnService->updateReturn($customerReturn, $validated, $items, $userId);
    }
}
