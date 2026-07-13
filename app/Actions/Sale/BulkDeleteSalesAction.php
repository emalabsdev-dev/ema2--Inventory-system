<?php

declare(strict_types=1);

namespace App\Actions\Sale;

use App\Models\Sale;
use App\Services\Sale\SaleService;
use Illuminate\Support\Facades\DB;

class BulkDeleteSalesAction
{
    public function __construct(
        private readonly SaleService $saleService,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        DB::transaction(function () use ($ids): void {
            $sales = Sale::whereIn('id', $ids)->get();

            foreach ($sales as $sale) {
                if ($this->saleService->hasReservation($sale)) {
                    $this->saleService->releaseSaleReservation($sale);
                }
            }

            Sale::whereIn('id', $ids)->delete();
        });
    }
}
