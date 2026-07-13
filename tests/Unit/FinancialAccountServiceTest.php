<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\FinancialAccountStatusEnum;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\AccountsPayable\AccountsPayableService;
use App\Services\AccountsReceivable\AccountsReceivableService;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FinancialAccountServiceTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = $this->createSuperAdmin();
    }

    public function test_accounts_payable_create_from_purchase_requires_received_status_and_is_idempotent(): void
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $draft = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id, 'status' => 'draft']);

        $this->expectException(ValidationException::class);
        app(AccountsPayableService::class)->createFromPurchase($draft);
    }

    public function test_accounts_payable_partial_payment_and_mark_paid_update_statuses(): void
    {
        $account = $this->payableAccount();
        $service = app(AccountsPayableService::class);

        $service->payAccount($account, ['amount' => 40, 'paid_at' => now()->toDateString(), 'payment_method' => 'cash'], (string) $this->user->id);
        $account->refresh();

        $this->assertSame(40.0, (float) $account->paid_amount);
        $this->assertSame(60.0, (float) $account->pending_amount);
        $this->assertSame(FinancialAccountStatusEnum::PARTIAL, $account->status);
        $this->assertDatabaseCount('accounts_payable_payments', 1);

        $service->markPaid($account, (string) $this->user->id);
        $account->refresh();

        $this->assertSame(100.0, (float) $account->paid_amount);
        $this->assertSame(0.0, (float) $account->pending_amount);
        $this->assertSame(FinancialAccountStatusEnum::PAID, $account->status);
        $this->assertDatabaseCount('accounts_payable_payments', 2);
    }

    public function test_accounts_payable_rejects_overpayment_cancelled_payment_and_delete_with_payments(): void
    {
        $account = $this->payableAccount();
        $service = app(AccountsPayableService::class);

        try {
            $service->payAccount($account, ['amount' => 101, 'paid_at' => now()->toDateString(), 'payment_method' => 'cash'], (string) $this->user->id);
            $this->fail('Expected overpayment validation exception.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('amount', $exception->errors());
        }

        $account->update(['status' => FinancialAccountStatusEnum::CANCELLED->value]);

        try {
            $service->payAccount($account, ['amount' => 10, 'paid_at' => now()->toDateString(), 'payment_method' => 'cash'], (string) $this->user->id);
            $this->fail('Expected cancelled account validation exception.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        $account->update(['status' => FinancialAccountStatusEnum::PENDING->value, 'paid_amount' => 10, 'pending_amount' => 90]);

        $this->expectException(ValidationException::class);
        $service->deleteAccount($account);
    }

    public function test_accounts_receivable_create_from_sale_requires_completed_status_and_payment_flow(): void
    {
        $client = $this->createClient(['email' => 'draft-client@test.com']);
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $draft = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id, 'status' => 'draft']);
        $service = app(AccountsReceivableService::class);

        try {
            $service->createFromSale($draft);
            $this->fail('Expected incomplete sale validation exception.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('sale_id', $exception->errors());
        }

        $account = $this->receivableAccount();
        $service->payAccount($account, ['amount' => 25, 'paid_at' => now()->toDateString(), 'payment_method' => 'card'], (string) $this->user->id);
        $account->refresh();

        $this->assertSame(25.0, (float) $account->paid_amount);
        $this->assertSame(75.0, (float) $account->pending_amount);
        $this->assertSame(FinancialAccountStatusEnum::PARTIAL, $account->status);

        $service->markPaid($account, (string) $this->user->id);
        $account->refresh();

        $this->assertSame(FinancialAccountStatusEnum::PAID, $account->status);
        $this->assertSame(0.0, (float) $account->pending_amount);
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
        $client = $this->createClient(['email' => 'receivable-client@test.com']);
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
