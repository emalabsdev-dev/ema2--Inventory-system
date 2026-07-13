<?php

declare(strict_types=1);

namespace App\Actions\Sale;

use App\Models\Sale;
use App\Services\Sale\SaleService;

class DeleteSaleAction
{
    public function __construct(
        private readonly SaleService $saleService,
    ) {}

    public function execute(Sale $sale): void
    {
        if ($this->saleService->hasReservation($sale)) {
            $this->saleService->releaseSaleReservation($sale);
        }

        $sale->delete();
    }
}
