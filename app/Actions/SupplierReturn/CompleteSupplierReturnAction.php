<?php

declare(strict_types=1);

namespace App\Actions\SupplierReturn;

use App\Models\SupplierReturn;
use App\Services\SupplierReturn\SupplierReturnService;

class CompleteSupplierReturnAction
{
    public function __construct(
        private readonly SupplierReturnService $service,
    ) {}

    public function execute(string $id, string $userId): SupplierReturn
    {
        return $this->service->completeReturn($id, $userId);
    }
}
