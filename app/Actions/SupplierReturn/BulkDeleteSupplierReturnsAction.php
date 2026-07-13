<?php

declare(strict_types=1);

namespace App\Actions\SupplierReturn;

use App\Services\SupplierReturn\SupplierReturnService;

class BulkDeleteSupplierReturnsAction
{
    public function __construct(
        private readonly SupplierReturnService $service,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->service->bulkDeleteReturns($ids);
    }
}
