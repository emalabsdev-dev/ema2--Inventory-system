<?php

declare(strict_types=1);

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Services\Supplier\SupplierService;

class UpdateSupplierAction
{
    public function __construct(
        private readonly SupplierService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(Supplier $supplier, array $validated): Supplier
    {
        return $this->service->updateSupplier($supplier, $validated);
    }
}
