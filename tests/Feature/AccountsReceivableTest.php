<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AccountsReceivable;
use App\Models\Sale;
use App\Models\User;
use App\Models\Warehouse;
use Tests\TestCase;

class AccountsReceivableTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->authenticate();
    }

    public function test_index_returns_accounts_receivable(): void
    {
        $client = $this->createClient();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $sale1 = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id]);
        $sale2 = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id]);
        $sale3 = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id]);

        AccountsReceivable::factory()->create(['sale_id' => $sale1->id, 'client_id' => $client->id]);
        AccountsReceivable::factory()->create(['sale_id' => $sale2->id, 'client_id' => $client->id]);
        AccountsReceivable::factory()->create(['sale_id' => $sale3->id, 'client_id' => $client->id]);

        $response = $this->getJson('/api/accounts-receivable');

        $response->assertStatus(200);
    }

    public function test_show_returns_account_receivable(): void
    {
        $client = $this->createClient();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $sale = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id]);

        $ar = AccountsReceivable::factory()->create([
            'sale_id' => $sale->id,
            'client_id' => $client->id,
        ]);

        $response = $this->getJson("/api/accounts-receivable/{$ar->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['account']);
    }

    public function test_store_creates_account_receivable(): void
    {
        $client = $this->createClient();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $sale = Sale::factory()->create([
            'client_id' => $client->id,
            'warehouse_id' => $warehouse->id,
            'status' => 'completed',
        ]);

        $response = $this->postJson('/api/accounts-receivable', [
            'sale_id' => $sale->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['account']);
    }

    public function test_update_modifies_account_receivable(): void
    {
        $client = $this->createClient();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $sale = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id]);

        $ar = AccountsReceivable::factory()->create([
            'sale_id' => $sale->id,
            'client_id' => $client->id,
        ]);

        $response = $this->putJson("/api/accounts-receivable/{$ar->id}", [
            'paid_amount' => 250.00,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['account']);
    }

    public function test_destroy_deletes_account_receivable(): void
    {
        $client = $this->createClient();
        $warehouse = Warehouse::factory()->create(['status' => 'active']);
        $sale = Sale::factory()->create(['client_id' => $client->id, 'warehouse_id' => $warehouse->id]);

        $ar = AccountsReceivable::factory()->create([
            'sale_id' => $sale->id,
            'client_id' => $client->id,
            'paid_amount' => 0,
            'pending_amount' => 100,
        ]);

        $response = $this->deleteJson("/api/accounts-receivable/{$ar->id}");

        $response->assertStatus(200)
            ->assertJsonStructure(['message']);
    }

    public function test_stats_returns_statistics(): void
    {
        $response = $this->getJson('/api/accounts-receivable/stats');

        $response->assertStatus(200);
    }
}
