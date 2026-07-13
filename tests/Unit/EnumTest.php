<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\CategoryStatusEnum;
use App\Enums\ClientStatusEnum;
use App\Enums\FinancialAccountStatusEnum;
use App\Enums\InventoryMovementTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\ProductStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Enums\ReturnStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Enums\StockCountStatusEnum;
use App\Enums\SupplierStatusEnum;
use App\Enums\SystemSettingGroupEnum;
use App\Enums\SystemSettingTypeEnum;
use App\Enums\TransferStatusEnum;
use App\Enums\UserStatusEnum;
use App\Enums\WarehouseStatusEnum;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_inventory_movement_type_enum_has_all_cases(): void
    {
        $cases = InventoryMovementTypeEnum::cases();
        $this->assertCount(10, $cases);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('manual_entry') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('manual_exit') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('adjustment') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('initial_stock') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('purchase') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('sale') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('transfer_in') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('transfer_out') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('return_customer') !== null);
        $this->assertTrue(InventoryMovementTypeEnum::tryFrom('return_supplier') !== null);
        $this->assertCount(10, $cases);
    }

    public function test_enum_values_are_strings(): void
    {
        $this->assertIsString(InventoryMovementTypeEnum::PURCHASE->value);
        $this->assertIsString(SaleStatusEnum::PENDING->value);
        $this->assertIsString(PurchaseStatusEnum::DRAFT->value);
        $this->assertIsString(TransferStatusEnum::DRAFT->value);
        $this->assertIsString(StockCountStatusEnum::DRAFT->value);
        $this->assertIsString(ReturnStatusEnum::DRAFT->value);
        $this->assertIsString(UserStatusEnum::ACTIVE->value);
        $this->assertIsString(WarehouseStatusEnum::ACTIVE->value);
        $this->assertIsString(ProductStatusEnum::ACTIVE->value);
        $this->assertIsString(CategoryStatusEnum::ACTIVE->value);
        $this->assertIsString(ClientStatusEnum::ACTIVE->value);
        $this->assertIsString(SupplierStatusEnum::ACTIVE->value);
        $this->assertIsString(PaymentStatusEnum::PENDING->value);
        $this->assertIsString(FinancialAccountStatusEnum::PENDING->value);
        $this->assertIsString(FinancialAccountStatusEnum::PAID->value);
        $this->assertIsString(FinancialAccountStatusEnum::OVERDUE->value);
        $this->assertIsString(FinancialAccountStatusEnum::CANCELLED->value);
        $this->assertIsString(SystemSettingTypeEnum::STRING->value);
        $this->assertIsString(SystemSettingGroupEnum::COMPANY->value);
    }

    public function test_sale_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(SaleStatusEnum::tryFrom('pending'));
        $this->assertNotNull(SaleStatusEnum::tryFrom('approved'));
        $this->assertNotNull(SaleStatusEnum::tryFrom('completed'));
        $this->assertNotNull(SaleStatusEnum::tryFrom('cancelled'));
        $this->assertNotNull(SaleStatusEnum::tryFrom('refunded'));
        $this->assertCount(9, SaleStatusEnum::cases());
    }

    public function test_purchase_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('draft'));
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('approved'));
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('ordered'));
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('sent'));
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('partial_received'));
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('received'));
        $this->assertNotNull(PurchaseStatusEnum::tryFrom('cancelled'));
        $this->assertCount(7, PurchaseStatusEnum::cases());
    }

    public function test_transfer_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(TransferStatusEnum::tryFrom('draft'));
        $this->assertNotNull(TransferStatusEnum::tryFrom('approved'));
        $this->assertNotNull(TransferStatusEnum::tryFrom('in_transit'));
        $this->assertNotNull(TransferStatusEnum::tryFrom('completed'));
        $this->assertNotNull(TransferStatusEnum::tryFrom('cancelled'));
        $this->assertCount(5, TransferStatusEnum::cases());
    }

    public function test_stock_count_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(StockCountStatusEnum::tryFrom('draft'));
        $this->assertNotNull(StockCountStatusEnum::tryFrom('counting'));
        $this->assertNotNull(StockCountStatusEnum::tryFrom('completed'));
        $this->assertNotNull(StockCountStatusEnum::tryFrom('adjusted'));
        $this->assertNotNull(StockCountStatusEnum::tryFrom('cancelled'));
        $this->assertCount(5, StockCountStatusEnum::cases());
    }

    public function test_return_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(ReturnStatusEnum::tryFrom('draft'));
        $this->assertNotNull(ReturnStatusEnum::tryFrom('completed'));
        $this->assertNotNull(ReturnStatusEnum::tryFrom('cancelled'));
        $this->assertCount(4, ReturnStatusEnum::cases());
    }

    public function test_inventory_movement_type_enum_matches_service_methods(): void
    {
        $entryTypes = [
            InventoryMovementTypeEnum::MANUAL_ENTRY->value,
            InventoryMovementTypeEnum::INITIAL_STOCK->value,
            InventoryMovementTypeEnum::PURCHASE->value,
            InventoryMovementTypeEnum::TRANSFER_IN->value,
            InventoryMovementTypeEnum::RETURN_CUSTOMER->value,
        ];

        $exitTypes = [
            InventoryMovementTypeEnum::MANUAL_EXIT->value,
            InventoryMovementTypeEnum::SALE->value,
            InventoryMovementTypeEnum::TRANSFER_OUT->value,
            InventoryMovementTypeEnum::RETURN_SUPPLIER->value,
        ];

        $this->assertCount(5, $entryTypes);
        $this->assertCount(4, $exitTypes);
        $this->assertNotContains(InventoryMovementTypeEnum::ADJUSTMENT->value, $entryTypes);
        $this->assertNotContains(InventoryMovementTypeEnum::ADJUSTMENT->value, $exitTypes);
    }

    public function test_user_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(UserStatusEnum::tryFrom('active'));
        $this->assertNotNull(UserStatusEnum::tryFrom('inactive'));
        $this->assertNotNull(UserStatusEnum::tryFrom('suspended'));
        $this->assertCount(3, UserStatusEnum::cases());
    }

    public function test_warehouse_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(WarehouseStatusEnum::tryFrom('active'));
        $this->assertNotNull(WarehouseStatusEnum::tryFrom('inactive'));
        $this->assertCount(2, WarehouseStatusEnum::cases());
    }

    public function test_product_status_enum_has_expected_cases(): void
    {
        $this->assertNotNull(ProductStatusEnum::tryFrom('active'));
        $this->assertNotNull(ProductStatusEnum::tryFrom('low_stock'));
        $this->assertNotNull(ProductStatusEnum::tryFrom('out_of_stock'));
        $this->assertNotNull(ProductStatusEnum::tryFrom('inactive'));
        $this->assertCount(4, ProductStatusEnum::cases());
    }

    public function test_empty_string_returns_null_for_all_enums(): void
    {
        $this->assertNull(InventoryMovementTypeEnum::tryFrom(''));
        $this->assertNull(SaleStatusEnum::tryFrom(''));
        $this->assertNull(PurchaseStatusEnum::tryFrom(''));
        $this->assertNull(TransferStatusEnum::tryFrom(''));
        $this->assertNull(StockCountStatusEnum::tryFrom(''));
        $this->assertNull(ReturnStatusEnum::tryFrom(''));
        $this->assertNull(UserStatusEnum::tryFrom(''));
        $this->assertNull(WarehouseStatusEnum::tryFrom(''));
        $this->assertNull(ProductStatusEnum::tryFrom(''));
        $this->assertNull(PaymentStatusEnum::tryFrom(''));
        $this->assertNull(FinancialAccountStatusEnum::tryFrom(''));
        $this->assertNull(SystemSettingTypeEnum::tryFrom(''));
        $this->assertNull(SystemSettingGroupEnum::tryFrom(''));
    }

    public function test_system_setting_enums_have_expected_cases(): void
    {
        $this->assertCount(9, SystemSettingTypeEnum::cases());
        $this->assertNotNull(SystemSettingTypeEnum::tryFrom('json'));
        $this->assertNotNull(SystemSettingTypeEnum::tryFrom('email'));
        $this->assertCount(10, SystemSettingGroupEnum::cases());
        $this->assertNotNull(SystemSettingGroupEnum::tryFrom('company'));
        $this->assertNotNull(SystemSettingGroupEnum::tryFrom('system'));
    }
}
