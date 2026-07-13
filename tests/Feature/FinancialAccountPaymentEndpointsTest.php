<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FinancialAccountStatusEnum;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\Warehouse;
use Tests\TestCase;

class FinancialAccountPaymentEndpointsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->authenticate();
    }

    public function test_accounts_payable_payment_endpoint_records_payment(): void
    {
        $account = $this->payableAccount();

        $response = $this->postJson("/api/accounts-payable/{$account->id}/payments", [
            'amount' => 45,
            'paid_at' => now()->toDateString(),
            'payment_method' => 'cash',
            'reference' => 'PAY-001',
        ]);

        $response->assertOk()->assertJsonStructure(['account']);
        $this->assertDatabaseHas('accounts_payable_payments', ['accounts_payable_id' => $account->id, 'amount' => 45]);
        $this->assertSame(FinancialAccountStatusEnum::PARTIAL, $account->fresh()?->status);
    }

    public function test_accounts_payable_mark_paid_endpoint_marks_account_paid(): void
    {
        $account = $this->payableAccount();

        $this->postJson("/api/accounts-payable/{$account->id}/mark-paid")->assertOk();

        $this->assertSame(FinancialAccountStatusEnum::PAID, $account->fresh()?->status);
        $this->assertSame(0.0, (float) $account->fresh()?->pending_amount);
    }

    public function test_accounts_receivable_payment_endpoint_records_payment(): void
    {
        $account = $this->receivableAccount();

        $response = $this->postJson("/api/accounts-receivable/{$account->id}/payments", [
            'amount' => 30,
            'paid_at' => now()->toDateString(),
            'payment_method' => 'card',
        ]);

        $response->assertOk()->assertJsonStructure(['account']);
        $this->assertDatabaseHas('accounts_receivable_payments', ['accounts_receivable_id' => $account->id, 'amount' => 30]);
        $this->assertSame(FinancialAccountStatusEnum::PARTIAL, $account->fresh()?->status);
    }

    public function test_accounts_receivable_mark_paid_endpoint_marks_account_paid(): void
    {
        $account = $this->receivableAccount();

        $this->postJson("/api/accounts-receivable/{$account->id}/mark-paid")->assertOk();

        $this->assertSame(FinancialAccountStatusEnum::PAID, $account->fresh()?->status);
        $this->assertSame(0.0, (float) $account->fresh()?->pending_amount);
    }

    public function test_payment_endpoint_validates_required_payment_fields(): void
    {
        $account = $this->payableAccount();

        $this->postJson("/api/accounts-payable/{$account->id}/payments", [
            'amount' => 0,
        ])->assertUnprocessable()->assertJsonValidationErrors(['amount', 'paid_at', 'payment_method']);
    }

    private function payableAccount(): AccountsPayable
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $purchase = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id, 'status' => 'received', 'total_amount' => 100]);

        return AccountsPayable::factory()->create([
            'purchase_order_id' => $purchase->id,
            'supplier_id' => $supplier->id,
            'total_amount' => 100,
            'paid_amount' => 0,
            'pending_amount' => 100,
            'status' => FinancialAccountStatusEnum::PENDING->value,
        ]);
    }

    private function receivableAccount(): AccountsReceivable
    {
        $client = $this->createClient();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $sale = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id, 'status' => 'completed', 'total_amount' => 100]);

        return AccountsReceivable::factory()->create([
            'sale_id' => $sale->id,
            'client_id' => $client->id,
            'total_amount' => 100,
            'paid_amount' => 0,
            'pending_amount' => 100,
            'status' => FinancialAccountStatusEnum::PENDING->value,
        ]);
    }
}
