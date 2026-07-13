<?php

declare(strict_types=1);

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Services\Supplier\SupplierService;

class DeleteSupplierAction
{
    public function __construct(
        private readonly SupplierService $service,
    ) {}

    public function execute(Supplier $supplier): void
    {
        $this->service->deleteSupplier($supplier);
    }
}
