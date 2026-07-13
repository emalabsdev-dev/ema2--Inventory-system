<?php

declare(strict_types=1);

namespace App\Actions\Supplier;

use App\Models\Supplier;
use App\Services\Supplier\SupplierService;

class CreateSupplierAction
{
    public function __construct(
        private readonly SupplierService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(array $validated): Supplier
    {
        return $this->service->createSupplier($validated);
    }
}
