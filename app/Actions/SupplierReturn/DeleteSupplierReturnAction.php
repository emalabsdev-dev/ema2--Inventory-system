<?php

declare(strict_types=1);

namespace App\Actions\SupplierReturn;

use App\Models\SupplierReturn;
use App\Services\SupplierReturn\SupplierReturnService;

class DeleteSupplierReturnAction
{
    public function __construct(
        private readonly SupplierReturnService $service,
    ) {}

    public function execute(SupplierReturn $supplierReturn): void
    {
        $this->service->deleteReturn($supplierReturn);
    }
}
