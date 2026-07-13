<?php

declare(strict_types=1);

namespace App\Actions\CustomerReturn;

use App\Services\CustomerReturn\CustomerReturnService;

class BulkDeleteCustomerReturnsAction
{
    public function __construct(
        private readonly CustomerReturnService $customerReturnService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->customerReturnService->bulkDeleteReturns($ids);
    }
}
