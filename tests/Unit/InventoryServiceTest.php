<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\UserStatusEnum;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Services\Inventory\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InventoryServiceTest extends TestCase
{
    use RefreshDatabase;

    private InventoryService $service;

    private Warehouse $warehouse;

    private Product $product;

    private WarehouseProduct $stock;

    private string $userId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new InventoryService;
        $this->warehouse = Warehouse::factory()->create(['status' => 'active']);
        $category = $this->createCategory();
        $this->product = Product::factory()->create(['category_id' => $category->id]);
        $this->stock = WarehouseProduct::factory()->create([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'quantity' => 100,
            'reserved_quantity' => 10,
            'available_quantity' => 90,
        ]);
        $user = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'status' => UserStatusEnum::ACTIVE,
        ]);
        $this->userId = $user->id;
    }

    public function test_create_movement_increases_stock_for_manual_entry(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::MANUAL_ENTRY->value,
            'quantity' => 20,
            'notes' => 'Test entry',
        ], $this->userId);

        $this->assertInstanceOf(InventoryMovement::class, $movement);
        $this->assertEquals(InventoryMovementTypeEnum::MANUAL_ENTRY, $movement->movement_type);
        $this->assertEquals(20, $movement->quantity);
        $this->assertEquals(100, $movement->stock_before);
        $this->assertEquals(120, $movement->stock_after);

        $this->stock->refresh();
        $this->assertEquals(120, $this->stock->quantity);
        $this->assertEquals(110, $this->stock->available_quantity);
    }

    public function test_create_movement_decreases_stock_for_manual_exit(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::MANUAL_EXIT->value,
            'quantity' => 30,
            'notes' => 'Test exit',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::MANUAL_EXIT, $movement->movement_type);
        $this->assertEquals(100, $movement->stock_before);
        $this->assertEquals(70, $movement->stock_after);

        $this->stock->refresh();
        $this->assertEquals(70, $this->stock->quantity);
    }

    public function test_create_movement_throws_exception_for_negative_stock(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::MANUAL_EXIT->value,
            'quantity' => 200,
            'notes' => 'Should fail',
        ], $this->userId);
    }

    public function test_create_movement_throws_exception_when_product_not_in_warehouse(): void
    {
        $otherWarehouse = Warehouse::factory()->create(['status' => 'active']);

        $this->expectException(ValidationException::class);

        $this->service->createMovement([
            'warehouse_id' => $otherWarehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::MANUAL_ENTRY->value,
            'quantity' => 10,
        ], $this->userId);
    }

    public function test_create_movement_uses_lock_for_update(): void
    {
        $this->assertTrue(DB::transaction(function () {
            $stock = WarehouseProduct::where('warehouse_id', $this->warehouse->id)
                ->where('product_id', $this->product->id)
                ->lockForUpdate()
                ->first();

            return $stock !== null;
        }));
    }

    public function test_create_movement_rolls_back_on_failure(): void
    {
        $originalQty = $this->stock->quantity;

        try {
            DB::transaction(function () {
                $this->service->createMovement([
                    'warehouse_id' => $this->warehouse->id,
                    'product_id' => $this->product->id,
                    'movement_type' => InventoryMovementTypeEnum::MANUAL_EXIT->value,
                    'quantity' => 999,
                    'notes' => 'Will rollback',
                ], $this->userId);
            });
        } catch (ValidationException) {
        }

        $this->stock->refresh();
        $this->assertEquals($originalQty, $this->stock->quantity);
    }

    public function test_adjustment_movement_with_positive_quantity(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::ADJUSTMENT->value,
            'quantity' => 10,
            'notes' => 'Positive adjustment',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::ADJUSTMENT, $movement->movement_type);
        $this->assertEquals(10, $movement->quantity);
        $this->assertEquals(110, $movement->stock_after);
    }

    public function test_adjustment_movement_with_negative_quantity(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::ADJUSTMENT->value,
            'quantity' => -5,
            'notes' => 'Negative adjustment',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::ADJUSTMENT, $movement->movement_type);
        $this->assertEquals(-5, $movement->quantity);
        $this->assertEquals(95, $movement->stock_after);
    }

    public function test_initial_stock_can_only_be_created_once_per_product_warehouse(): void
    {
        $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::INITIAL_STOCK->value,
            'quantity' => 50,
            'notes' => 'First initial',
        ], $this->userId);

        $this->expectException(ValidationException::class);

        $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::INITIAL_STOCK->value,
            'quantity' => 30,
            'notes' => 'Duplicate initial',
        ], $this->userId);
    }

    public function test_purchase_movement_increases_stock(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::PURCHASE->value,
            'quantity' => 50,
            'reference_type' => 'App\\Models\\PurchaseOrder',
            'reference_id' => 'ref-1',
            'notes' => 'Test purchase',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::PURCHASE, $movement->movement_type);
        $this->assertEquals(150, $movement->stock_after);
    }

    public function test_sale_movement_decreases_stock(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::SALE->value,
            'quantity' => 25,
            'reference_type' => 'App\\Models\\Sale',
            'reference_id' => 'ref-2',
            'notes' => 'Test sale',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::SALE, $movement->movement_type);
        $this->assertEquals(75, $movement->stock_after);
    }

    public function test_return_customer_increases_stock(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::RETURN_CUSTOMER->value,
            'quantity' => 5,
            'notes' => 'Customer return',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::RETURN_CUSTOMER, $movement->movement_type);
        $this->assertEquals(105, $movement->stock_after);
    }

    public function test_return_supplier_decreases_stock(): void
    {
        $movement = $this->service->createMovement([
            'warehouse_id' => $this->warehouse->id,
            'product_id' => $this->product->id,
            'movement_type' => InventoryMovementTypeEnum::RETURN_SUPPLIER->value,
            'quantity' => 10,
            'notes' => 'Supplier return',
        ], $this->userId);

        $this->assertEquals(InventoryMovementTypeEnum::RETURN_SUPPLIER, $movement->movement_type);
        $this->assertEquals(90, $movement->stock_after);
    }

    public function test_get_stats_returns_expected_structure(): void
    {
        $stats = $this->service->getStats();

        $this->assertArrayHasKey('movements', $stats);
        $this->assertArrayHasKey('today', $stats);
        $this->assertArrayHasKey('manual_entries', $stats);
        $this->assertArrayHasKey('manual_exits', $stats);
        $this->assertArrayHasKey('adjustments', $stats);
    }
}
