<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PermissionSeeder::class);
        $this->call(SupplierPermissionSeeder::class);
        $this->call(PurchasePermissionSeeder::class);
        $this->call(ProductPermissionSeeder::class);
        $this->call(WarehousePermissionSeeder::class);
        $this->call(WarehouseProductPermissionSeeder::class);
        $this->call(InventoryPermissionSeeder::class);
        $this->call(KardexPermissionSeeder::class);
        $this->call(SalePermissionSeeder::class);
        $this->call(TransferPermissionSeeder::class);
        $this->call(StockCountPermissionSeeder::class);
        $this->call(ReturnPermissionSeeder::class);
        $this->call(FinancePermissionSeeder::class);
        $this->call(DashboardPermissionSeeder::class);
        $this->call(ReportPermissionSeeder::class);
        $this->call(AuditPermissionSeeder::class);
        $this->call(NotificationPermissionSeeder::class);
        $this->call(SettingsPermissionSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(WarehouseSeeder::class);
        $this->call(WarehouseProductSeeder::class);
        $this->call(InventoryMovementSeeder::class);
        $this->call(PurchaseOrderSeeder::class);
        $this->call(SaleSeeder::class);
        $this->call(TransferOrderSeeder::class);
        $this->call(StockCountSeeder::class);
        $this->call(FinanceSeeder::class);
        $this->call(AuditLogSeeder::class);
        $this->call(NotificationSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DemoDataSeeder::class);
    }
}
