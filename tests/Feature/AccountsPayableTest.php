<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AccountsPayable;
use App\Models\PurchaseOrder;
use App\Models\User;
use App\Models\Warehouse;
use Tests\TestCase;

class AccountsPayableTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_accounts_payable(): void
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $po1 = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id]);
        $po2 = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id]);
        $po3 = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id]);

        AccountsPayable::factory()->create(['purchase_order_id' => $po1->id, 'supplier_id' => $supplier->id]);
        AccountsPayable::factory()->create(['purchase_order_id' => $po2->id, 'supplier_id' => $supplier->id]);
        AccountsPayable::factory()->create(['purchase_order_id' => $po3->id, 'supplier_id' => $supplier->id]);

        $response = $this->getJson('/api/accounts-payable');

        $response->assertStatus(200);
    }

    public function test_show_returns_account_payable(): void
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $po = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id]);

        $ap = AccountsPayable::factory()->create([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
        ]);

        $response = $this->getJson("/api/accounts-payable/{$ap->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['account']);
    }

    public function test_store_creates_account_payable(): void
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $po = PurchaseOrder::factory()->create([
            'supplier_id' => $supplier->id,
            'warehouse_id' => $warehouse->id,
            'status' => 'received',
        ]);

        $response = $this->postJson('/api/accounts-payable', [
            'purchase_order_id' => $po->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['account']);
    }

    public function test_update_modifies_account_payable(): void
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $po = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id]);

        $ap = AccountsPayable::factory()->create([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
        ]);

        $response = $this->putJson("/api/accounts-payable/{$ap->id}", [
            'paid_amount' => 250.00,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['account']);
    }

    public function test_destroy_deletes_account_payable(): void
    {
        $supplier = $this->createSupplier();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $po = PurchaseOrder::factory()->create(['supplier_id' => $supplier->id, 'warehouse_id' => $warehouse->id]);

        $ap = AccountsPayable::factory()->create([
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'paid_amount' => 0,
            'pending_amount' => 100,
        ]);

        $response = $this->deleteJson("/api/accounts-payable/{$ap->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_stats_returns_statistics(): void
    {
        $response = $this->getJson('/api/accounts-payable/stats');

        $response->assertStatus(200);
    }
}
