<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    public function run(): void
    {
        Sale::query()->where('status', SaleStatusEnum::COMPLETED->value)->doesntHave('accountsReceivable')->get()->each(function (Sale $sale): void {
            AccountsReceivable::create([
                'sale_id' => $sale->id,
                'client_id' => $sale->client_id,
                'total_amount' => $sale->total_amount,
                'paid_amount' => 0,
                'pending_amount' => $sale->total_amount,
                'issued_at' => $sale->sale_date,
                'due_at' => $sale->due_date,
                'status' => FinancialAccountStatusEnum::PENDING->value,
            ]);
        });

        PurchaseOrder::query()->where('status', PurchaseStatusEnum::RECEIVED->value)->doesntHave('accountsPayable')->get()->each(function (PurchaseOrder $order): void {
            AccountsPayable::create([
                'purchase_order_id' => $order->id,
                'supplier_id' => $order->supplier_id,
                'total_amount' => $order->total_amount,
                'paid_amount' => 0,
                'pending_amount' => $order->total_amount,
                'issued_at' => $order->order_date,
                'due_at' => $order->expected_date,
                'status' => FinancialAccountStatusEnum::PENDING->value,
            ]);
        });
    }
}
