<?php

declare(strict_types=1);

namespace App\Actions\SupplierReturn;

use App\Models\SupplierReturn;
use App\Services\SupplierReturn\SupplierReturnService;

class RestoreSupplierReturnAction
{
    public function __construct(
        private readonly SupplierReturnService $service,
    ) {}

    public function execute(string $id): SupplierReturn
    {
        return $this->service->restoreReturn($id);
    }
}
