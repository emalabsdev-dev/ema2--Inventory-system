<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Enums\ReturnStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Enums\StockCountStatusEnum;
use App\Enums\TransferStatusEnum;
use App\Enums\UserStatusEnum;
use App\Enums\WarehouseStatusEnum;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Client;
use App\Models\CustomerReturn;
use App\Models\InventoryMovement;
use App\Models\Notification;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Role;
use App\Models\RoleMetadata;
use App\Models\Sale;
use App\Models\StockCount;
use App\Models\Supplier;
use App\Models\SupplierReturn;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DemoDataSeeder extends Seeder
{
    /** @var array<string, string> */
    private array $users = [];

    public function run(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function (): void {
            $this->seedRolesAndUsers();
            $categories = $this->seedCategories();
            $suppliers = $this->seedSuppliers();
            $clients = $this->seedClients();
            $warehouses = $this->seedWarehouses();
            $products = $this->seedProducts($categories);
            $this->seedWarehouseStock($warehouses, $products);
            $purchases = $this->seedPurchases($suppliers, $warehouses, $products);
            $sales = $this->seedSales($clients, $warehouses, $products);
            $transfer = $this->seedTransfer($warehouses, $products);
            $stockCount = $this->seedStockCount($warehouses, $products);
            $this->seedReturns($purchases, $sales, $warehouses);
            $this->seedFinance($purchases, $sales);
            $this->seedNotifications($purchases, $sales, $transfer, $stockCount);
            $this->seedAudit($purchases, $sales, $transfer);
        });

        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function seedRolesAndUsers(): void
    {
        $this->role('Administrador Demo', Permission::query()->pluck('name')->all(), 'Administracion completa para presentaciones.');
        $this->role('Supervisor Demo', ['dashboard.view', 'products.view', 'warehouses.view', 'warehouse-products.view', 'inventory-movements.view', 'purchases.view', 'sales.view', 'transfers.view', 'stock-counts.view', 'reports.view', 'audit.view', 'notifications.view'], 'Supervision operativa y reportes.');
        $this->role('Vendedor Demo', ['dashboard.view', 'clients.view', 'clients.create', 'clients.edit', 'products.view', 'warehouse-products.view', 'sales.view', 'sales.create', 'sales.edit', 'accounts-receivable.view', 'accounts-receivable.pay', 'notifications.view'], 'Ventas, clientes y cobros.');
        $this->role('Operador Demo', ['dashboard.view', 'products.view', 'warehouses.view', 'warehouse-products.view', 'inventory-movements.view', 'inventory-movements.create', 'transfers.view', 'transfers.create', 'stock-counts.view', 'stock-counts.create', 'stock-counts.edit', 'notifications.view'], 'Inventario, movimientos, transferencias y conteos.');

        $this->user('Administrador Demo', 'admin@inventorypro.demo', 'Administrador Demo');
        $this->user('Supervisor Demo', 'supervisor@inventorypro.demo', 'Supervisor Demo');
        $this->user('Vendedor Demo', 'vendedor@inventorypro.demo', 'Vendedor Demo');
        $this->user('Operador Demo', 'operador@inventorypro.demo', 'Operador Demo');
    }

    /** @param array<int, string> $permissions */
    private function role(string $name, array $permissions, string $description): void
    {
        $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        RoleMetadata::updateOrCreate(['role_id' => $role->id], ['is_system' => true, 'description' => $description]);
        $role->syncPermissions(Permission::query()->whereIn('name', $permissions)->get());
    }

    private function user(string $name, string $email, string $role): void
    {
        $user = User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => Hash::make('Demo123!'), 'status' => UserStatusEnum::ACTIVE]);
        $user->assignRole($role);
        $this->users[$role] = $user->id;
    }

    /** @return array<string, Category> */
    private function seedCategories(): array
    {
        $rows = [
            ['Equipos de Computo', 'Laptops, estaciones y terminales de punto de venta', 'Monitor', 'Laura Rios'],
            ['Perifericos', 'Lectores, impresoras, teclados y accesorios operativos', 'Keyboard', 'Carlos Vega'],
            ['Redes y Conectividad', 'Routers, switches, access points y cableado', 'Network', 'Mateo Salas'],
            ['Consumibles', 'Etiquetas, rollos, tintas y suministros recurrentes', 'Package', 'Sofia Marin'],
        ];

        $categories = [];
        foreach ($rows as [$name, $description, $icon, $responsible]) {
            $category = Category::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'description' => $description, 'icon' => $icon, 'status' => 'active', 'responsible' => $responsible]);
            $categories[$name] = $category;
        }

        return $categories;
    }

    /** @return array<string, Supplier> */
    private function seedSuppliers(): array
    {
        $rows = [
            ['Andes Tech Import SAC', 'Mariana Torres', 'compras@andestech.demo', 'PE-20548976124', 'Lima'],
            ['Logistica Norte Digital', 'Rafael Mendoza', 'ventas@lognorte.demo', 'PE-20678124590', 'Trujillo'],
            ['Soluciones Retail Pro', 'Valeria Campos', 'contacto@retailpro.demo', 'PE-20451236987', 'Arequipa'],
        ];

        $suppliers = [];
        foreach ($rows as [$company, $contact, $email, $taxId, $city]) {
            $suppliers[$company] = Supplier::updateOrCreate(['email' => $email], ['company_name' => $company, 'contact_name' => $contact, 'phone' => '+51 1 555 01'.random_int(10, 99), 'tax_id' => $taxId, 'address' => 'Av. Industrial 245', 'city' => $city, 'country' => 'Peru', 'website' => 'https://'.Str::slug($company).'.demo', 'status' => 'active', 'notes' => 'Proveedor demo con condiciones comerciales vigentes.']);
        }

        return $suppliers;
    }

    /** @return array<string, Client> */
    private function seedClients(): array
    {
        $rows = [
            ['Claudia', 'Herrera', 'claudia.herrera@grupomercurio.demo', 'Grupo Mercurio Retail', '20184561230', 'Lima'],
            ['Jorge', 'Palacios', 'jorge.palacios@clinicasanrafael.demo', 'Clinica San Rafael', '20457896321', 'Lima'],
            ['Natalia', 'Reyes', 'natalia.reyes@distribuidoracentral.demo', 'Distribuidora Central', '20632589741', 'Cusco'],
            ['Marco', 'Silva', 'marco.silva@cafeteriasurbanas.demo', 'Cafeterias Urbanas', '20589631472', 'Arequipa'],
        ];

        $clients = [];
        foreach ($rows as [$name, $lastName, $email, $company, $document, $city]) {
            $clients[$company] = Client::updateOrCreate(['email' => $email], ['name' => $name, 'last_name' => $lastName, 'phone' => '+51 9'.random_int(10000000, 99999999), 'document_type' => 'RUC', 'document_number' => $document, 'company' => $company, 'address' => 'Calle Comercial 128', 'city' => $city, 'state' => $city, 'postal_code' => '15001', 'country' => 'Peru', 'status' => 'active', 'notes' => 'Cliente demo con historial de compras empresariales.']);
        }

        return $clients;
    }

    /** @return array<string, Warehouse> */
    private function seedWarehouses(): array
    {
        $rows = [
            ['Centro de Distribucion Lima', 'CD-LIM', true, 'Lima', 'Paola Benites'],
            ['Almacen Norte Trujillo', 'ALM-NOR', false, 'Trujillo', 'Hugo Salazar'],
            ['Almacen Sur Arequipa', 'ALM-SUR', false, 'Arequipa', 'Elena Prado'],
        ];

        $warehouses = [];
        foreach ($rows as [$name, $code, $main, $city, $manager]) {
            $warehouses[$code] = Warehouse::updateOrCreate(['code' => $code], ['name' => $name, 'address' => 'Parque Industrial '.$city, 'city' => $city, 'state' => $city, 'country' => 'Peru', 'phone' => '+51 1 444 22'.random_int(10, 99), 'email' => strtolower($code).'@inventorypro.demo', 'manager' => $manager, 'description' => 'Ubicacion demo para operaciones de inventario.', 'status' => WarehouseStatusEnum::ACTIVE->value, 'is_main' => $main]);
        }

        return $warehouses;
    }

    /** @param array<string, Category> $categories @return array<string, Product> */
    private function seedProducts(array $categories): array
    {
        $rows = [
            ['LTP-ELI-14P', 'Laptop empresarial Elite 14 Pro', 'NovaTech', 'Equipos de Computo', 680, 1050, 18],
            ['POS-TOU-15X', 'Terminal POS tactil 15 pulgadas', 'RetailOne', 'Equipos de Computo', 520, 890, 18],
            ['SCN-ZEB-2D', 'Lector codigo barras 2D industrial', 'Zebra', 'Perifericos', 95, 165, 18],
            ['PRN-TCK-80', 'Impresora termica tickets 80mm', 'PrintMax', 'Perifericos', 120, 210, 18],
            ['RTR-MSH-AX6', 'Router mesh WiFi 6 empresarial', 'NetCore', 'Redes y Conectividad', 140, 245, 18],
            ['SWT-24G-POE', 'Switch 24 puertos PoE gestionable', 'NetCore', 'Redes y Conectividad', 310, 520, 18],
            ['LBL-THER-40', 'Etiquetas termicas 40x30 pack 1000', 'LabelPro', 'Consumibles', 8, 15, 18],
            ['ROL-TCK-80', 'Rollo termico 80mm caja x50', 'PaperLine', 'Consumibles', 22, 39, 18],
        ];

        $products = [];
        foreach ($rows as [$sku, $name, $brand, $categoryName, $cost, $price, $tax]) {
            $products[$sku] = Product::updateOrCreate(['sku' => $sku], ['barcode' => '775'.random_int(1000000000, 9999999999), 'name' => $name, 'description' => 'Producto demo usado en compras, ventas, transferencias y reportes.', 'brand' => $brand, 'category_id' => $categories[$categoryName]->id, 'unit' => str_starts_with($sku, 'LBL') || str_starts_with($sku, 'ROL') ? 'box' : 'unit', 'cost' => $cost, 'price' => $price, 'tax_rate' => $tax, 'stock_min' => 10, 'stock_max' => 250, 'current_stock' => 0, 'status' => 'active', 'variants' => [], 'history' => [['event' => 'demo_created', 'label' => 'Producto demo creado', 'at' => now()->subDays(45)->toISOString()]]]);
        }

        return $products;
    }

    /** @param array<string, Warehouse> $warehouses @param array<string, Product> $products */
    private function seedWarehouseStock(array $warehouses, array $products): void
    {
        foreach (array_values($warehouses) as $warehouseIndex => $warehouse) {
            foreach (array_values($products) as $productIndex => $product) {
                $quantity = max(8, 120 - ($warehouseIndex * 25) - ($productIndex * 7));
                $stock = WarehouseProduct::updateOrCreate(['warehouse_id' => $warehouse->id, 'product_id' => $product->id], ['quantity' => $quantity, 'reserved_quantity' => 0, 'available_quantity' => $quantity, 'minimum_stock' => 10, 'maximum_stock' => 250]);
                InventoryMovement::firstOrCreate(['warehouse_product_id' => $stock->id, 'movement_type' => InventoryMovementTypeEnum::INITIAL_STOCK->value, 'reference_type' => 'demo'], ['warehouse_id' => $warehouse->id, 'product_id' => $product->id, 'quantity' => $quantity, 'stock_before' => 0, 'stock_after' => $quantity, 'notes' => 'Stock inicial demo coherente por almacen.', 'created_by' => $this->users['Operador Demo'] ?? null]);
            }
        }

        foreach ($products as $product) {
            $product->update(['current_stock' => WarehouseProduct::query()->where('product_id', $product->id)->sum('quantity')]);
        }
    }

    /** @param array<string, Supplier> $suppliers @param array<string, Warehouse> $warehouses @param array<string, Product> $products @return array<string, PurchaseOrder> */
    private function seedPurchases(array $suppliers, array $warehouses, array $products): array
    {
        $purchase = PurchaseOrder::updateOrCreate(['order_number' => 'PO-DEMO-2026-0001'], ['supplier_id' => reset($suppliers)->id, 'warehouse_id' => $warehouses['CD-LIM']->id, 'order_date' => now()->subDays(25)->toDateString(), 'expected_date' => now()->subDays(18)->toDateString(), 'currency' => 'USD', 'payment_method' => 'supplier_credit', 'payment_status' => PaymentStatusEnum::PENDING->value, 'status' => PurchaseStatusEnum::RECEIVED->value, 'received_at' => now()->subDays(18), 'inventory_processed_at' => now()->subDays(18), 'notes' => 'Compra demo recibida para reposicion de equipos.']);
        $this->purchaseItems($purchase, [[$products['LTP-ELI-14P'], 12], [$products['POS-TOU-15X'], 8], [$products['SCN-ZEB-2D'], 20]], true);

        $partial = PurchaseOrder::updateOrCreate(['order_number' => 'PO-DEMO-2026-0002'], ['supplier_id' => array_values($suppliers)[1]->id, 'warehouse_id' => $warehouses['ALM-NOR']->id, 'order_date' => now()->subDays(12)->toDateString(), 'expected_date' => now()->addDays(3)->toDateString(), 'currency' => 'USD', 'payment_method' => 'bank_transfer', 'payment_status' => PaymentStatusEnum::PENDING->value, 'status' => PurchaseStatusEnum::PARTIAL_RECEIVED->value, 'received_at' => now()->subDays(3), 'inventory_processed_at' => now()->subDays(3), 'notes' => 'Compra demo con recepcion parcial de consumibles.']);
        $this->purchaseItems($partial, [[$products['LBL-THER-40'], 60], [$products['ROL-TCK-80'], 45]], false);

        return ['received' => $purchase, 'partial' => $partial];
    }

    /** @param array<int, array{0: Product, 1: int}> $items */
    private function purchaseItems(PurchaseOrder $purchase, array $items, bool $fullyReceived): void
    {
        $purchase->items()->delete();
        foreach ($items as [$product, $quantity]) {
            $received = $fullyReceived ? $quantity : (int) floor($quantity / 2);
            $purchase->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'sku' => $product->sku, 'quantity' => $quantity, 'received_quantity' => $received, 'pending_quantity' => $quantity - $received, 'unit_cost' => $product->cost, 'subtotal' => $quantity * (float) $product->cost]);
        }
        $this->refreshPurchaseTotals($purchase);
    }

    /** @param array<string, Client> $clients @param array<string, Warehouse> $warehouses @param array<string, Product> $products @return array<string, Sale> */
    private function seedSales(array $clients, array $warehouses, array $products): array
    {
        $completed = Sale::updateOrCreate(['invoice_number' => 'INV-DEMO-2026-0001'], ['client_id' => reset($clients)->id, 'warehouse_id' => $warehouses['CD-LIM']->id, 'sale_date' => now()->subDays(7)->toDateString(), 'due_date' => now()->addDays(8)->toDateString(), 'currency' => 'USD', 'payment_method' => 'bank_transfer', 'payment_status' => PaymentStatusEnum::PENDING->value, 'status' => SaleStatusEnum::COMPLETED->value, 'delivered_at' => now()->subDays(6), 'inventory_processed_at' => now()->subDays(6), 'notes' => 'Venta demo completada a cliente corporativo.']);
        $this->saleItems($completed, [[$products['POS-TOU-15X'], 2], [$products['PRN-TCK-80'], 4], [$products['ROL-TCK-80'], 6]]);
        $this->saleMovements($completed);

        $pending = Sale::updateOrCreate(['invoice_number' => 'INV-DEMO-2026-0002'], ['client_id' => array_values($clients)[1]->id, 'warehouse_id' => $warehouses['ALM-SUR']->id, 'sale_date' => now()->subDays(2)->toDateString(), 'due_date' => now()->addDays(15)->toDateString(), 'currency' => 'USD', 'payment_method' => 'credit_card', 'payment_status' => PaymentStatusEnum::PENDING->value, 'status' => SaleStatusEnum::APPROVED->value, 'notes' => 'Venta demo aprobada con stock reservado.']);
        $this->saleItems($pending, [[$products['SCN-ZEB-2D'], 3], [$products['LBL-THER-40'], 10]]);

        return ['completed' => $completed, 'pending' => $pending];
    }

    /** @param array<int, array{0: Product, 1: int}> $items */
    private function saleItems(Sale $sale, array $items): void
    {
        $sale->items()->delete();
        foreach ($items as [$product, $quantity]) {
            $sale->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'sku' => $product->sku, 'quantity' => $quantity, 'unit_price' => $product->price, 'subtotal' => $quantity * (float) $product->price]);
        }
        $this->refreshSaleTotals($sale);
    }

    /** @param array<string, Warehouse> $warehouses @param array<string, Product> $products */
    private function seedTransfer(array $warehouses, array $products): TransferOrder
    {
        $transfer = TransferOrder::updateOrCreate(['transfer_number' => 'TR-DEMO-2026-0001'], ['origin_warehouse_id' => $warehouses['CD-LIM']->id, 'destination_warehouse_id' => $warehouses['ALM-NOR']->id, 'requested_by' => $this->users['Operador Demo'] ?? null, 'approved_by' => $this->users['Supervisor Demo'] ?? null, 'status' => TransferStatusEnum::COMPLETED->value, 'notes' => 'Transferencia demo completada para balancear stock norte.', 'transferred_at' => now()->subDays(4), 'received_at' => now()->subDays(4)]);
        $transfer->items()->delete();
        $transfer->items()->create(['product_id' => $products['SCN-ZEB-2D']->id, 'quantity' => 5]);
        $transfer->items()->create(['product_id' => $products['PRN-TCK-80']->id, 'quantity' => 3]);
        $this->transferMovements($transfer);

        return $transfer;
    }

    /** @param array<string, Warehouse> $warehouses @param array<string, Product> $products */
    private function seedStockCount(array $warehouses, array $products): StockCount
    {
        $stockCount = StockCount::updateOrCreate(['number' => 'SC-DEMO-2026-0001'], ['warehouse_id' => $warehouses['CD-LIM']->id, 'created_by' => $this->users['Operador Demo'] ?? null, 'approved_by' => $this->users['Supervisor Demo'] ?? null, 'status' => StockCountStatusEnum::ADJUSTED->value, 'started_at' => now()->subDays(5), 'completed_at' => now()->subDays(5)->addHours(2), 'adjusted_at' => now()->subDays(5)->addHours(3), 'notes' => 'Conteo demo con diferencia menor corregida.']);
        $stockCount->items()->delete();
        foreach (['LTP-ELI-14P' => -1, 'SWT-24G-POE' => 2, 'LBL-THER-40' => 0] as $sku => $difference) {
            $stock = WarehouseProduct::where('warehouse_id', $warehouses['CD-LIM']->id)->where('product_id', $products[$sku]->id)->firstOrFail();
            $expected = (int) $stock->quantity;
            $stockCount->items()->create(['warehouse_product_id' => $stock->id, 'product_id' => $stock->product_id, 'expected_quantity' => $expected, 'counted_quantity' => $expected + $difference, 'difference' => $difference, 'adjustment_processed_at' => $difference === 0 ? null : now()->subDays(5)->addHours(3)]);
        }

        return $stockCount;
    }

    /** @param array<string, PurchaseOrder> $purchases @param array<string, Sale> $sales @param array<string, Warehouse> $warehouses */
    private function seedReturns(array $purchases, array $sales, array $warehouses): void
    {
        $saleItem = $sales['completed']->items()->first();
        if ($saleItem !== null) {
            $customerReturn = CustomerReturn::updateOrCreate(['number' => 'CR-DEMO-2026-0001'], ['sale_id' => $sales['completed']->id, 'warehouse_id' => $warehouses['CD-LIM']->id, 'created_by' => $this->users['Vendedor Demo'] ?? null, 'approved_by' => $this->users['Supervisor Demo'] ?? null, 'status' => ReturnStatusEnum::COMPLETED->value, 'reason' => 'Cambio por compatibilidad', 'notes' => 'Devolucion demo procesada desde venta completada.', 'completed_at' => now()->subDays(3)]);
            $customerReturn->items()->delete();
            $customerReturn->items()->create(['sale_item_id' => $saleItem->id, 'product_id' => $saleItem->product_id, 'quantity' => 1, 'reason' => 'Compatibilidad con equipo existente']);
            $this->returnMovement($customerReturn, InventoryMovementTypeEnum::RETURN_CUSTOMER->value, 1);
        }

        $purchaseItem = $purchases['received']->items()->first();
        if ($purchaseItem !== null) {
            $supplierReturn = SupplierReturn::updateOrCreate(['number' => 'SR-DEMO-2026-0001'], ['purchase_order_id' => $purchases['received']->id, 'warehouse_id' => $warehouses['CD-LIM']->id, 'created_by' => $this->users['Operador Demo'] ?? null, 'approved_by' => $this->users['Supervisor Demo'] ?? null, 'status' => ReturnStatusEnum::COMPLETED->value, 'reason' => 'Garantia proveedor', 'notes' => 'Devolucion demo por equipo defectuoso.', 'completed_at' => now()->subDays(2)]);
            $supplierReturn->items()->delete();
            $supplierReturn->items()->create(['purchase_order_item_id' => $purchaseItem->id, 'product_id' => $purchaseItem->product_id, 'quantity' => 1, 'reason' => 'Defecto detectado en control de calidad']);
            $this->returnMovement($supplierReturn, InventoryMovementTypeEnum::RETURN_SUPPLIER->value, -1);
        }
    }

    private function saleMovements(Sale $sale): void
    {
        foreach ($sale->items()->get() as $item) {
            $stock = WarehouseProduct::where('warehouse_id', $sale->warehouse_id)->where('product_id', $item->product_id)->first();
            if (! $stock) {
                continue;
            }
            $quantity = (int) $item->quantity;
            InventoryMovement::firstOrCreate(['reference_type' => Sale::class, 'reference_id' => $sale->id, 'product_id' => $item->product_id, 'movement_type' => InventoryMovementTypeEnum::SALE->value], ['warehouse_product_id' => $stock->id, 'warehouse_id' => $stock->warehouse_id, 'quantity' => $quantity, 'stock_before' => (int) $stock->quantity, 'stock_after' => max(0, (int) $stock->quantity - $quantity), 'notes' => "Salida demo por venta {$sale->invoice_number}.", 'created_by' => $this->users['Operador Demo'] ?? null]);
        }
    }

    private function transferMovements(TransferOrder $transfer): void
    {
        foreach ($transfer->items()->get() as $item) {
            $origin = WarehouseProduct::where('warehouse_id', $transfer->origin_warehouse_id)->where('product_id', $item->product_id)->first();
            $destination = WarehouseProduct::where('warehouse_id', $transfer->destination_warehouse_id)->where('product_id', $item->product_id)->first();
            if (! $origin || ! $destination) {
                continue;
            }
            $quantity = (int) $item->quantity;
            InventoryMovement::firstOrCreate(['reference_type' => TransferOrder::class, 'reference_id' => $transfer->id, 'product_id' => $item->product_id, 'warehouse_id' => $origin->warehouse_id, 'movement_type' => InventoryMovementTypeEnum::TRANSFER_OUT->value], ['warehouse_product_id' => $origin->id, 'quantity' => $quantity, 'stock_before' => (int) $origin->quantity, 'stock_after' => max(0, (int) $origin->quantity - $quantity), 'notes' => "Salida demo por transferencia {$transfer->transfer_number}.", 'created_by' => $this->users['Operador Demo'] ?? null]);
            InventoryMovement::firstOrCreate(['reference_type' => TransferOrder::class, 'reference_id' => $transfer->id, 'product_id' => $item->product_id, 'warehouse_id' => $destination->warehouse_id, 'movement_type' => InventoryMovementTypeEnum::TRANSFER_IN->value], ['warehouse_product_id' => $destination->id, 'quantity' => $quantity, 'stock_before' => (int) $destination->quantity, 'stock_after' => (int) $destination->quantity + $quantity, 'notes' => "Entrada demo por transferencia {$transfer->transfer_number}.", 'created_by' => $this->users['Operador Demo'] ?? null]);
        }
    }

    private function returnMovement(CustomerReturn|SupplierReturn $return, string $type, int $direction): void
    {
        $item = $return->items()->first();
        if ($item === null) {
            return;
        }
        $stock = WarehouseProduct::where('warehouse_id', $return->warehouse_id)->where('product_id', $item->product_id)->first();
        if (! $stock) {
            return;
        }
        $quantity = (int) $item->quantity;
        $after = (int) $stock->quantity + ($quantity * $direction);
        InventoryMovement::firstOrCreate(['reference_type' => $return::class, 'reference_id' => $return->id, 'product_id' => $item->product_id, 'movement_type' => $type], ['warehouse_product_id' => $stock->id, 'warehouse_id' => $stock->warehouse_id, 'quantity' => $quantity, 'stock_before' => (int) $stock->quantity, 'stock_after' => max(0, $after), 'notes' => 'Movimiento demo asociado a devolucion.', 'created_by' => $this->users['Operador Demo'] ?? null]);
    }

    /** @param array<string, PurchaseOrder> $purchases @param array<string, Sale> $sales */
    private function seedFinance(array $purchases, array $sales): void
    {
        $payable = AccountsPayable::updateOrCreate(['purchase_order_id' => $purchases['received']->id], ['supplier_id' => $purchases['received']->supplier_id, 'total_amount' => $purchases['received']->total_amount, 'paid_amount' => (float) $purchases['received']->total_amount * 0.45, 'pending_amount' => (float) $purchases['received']->total_amount * 0.55, 'issued_at' => $purchases['received']->order_date, 'due_at' => now()->addDays(10)->toDateString(), 'status' => FinancialAccountStatusEnum::PARTIAL->value]);
        $payable->payments()->updateOrCreate(['reference' => 'PAY-DEMO-0001'], ['amount' => (float) $purchases['received']->total_amount * 0.45, 'paid_at' => now()->subDays(10)->toDateString(), 'created_by' => $this->users['Administrador Demo'] ?? null, 'payment_method' => 'bank_transfer', 'notes' => 'Pago parcial demo a proveedor.']);

        $receivable = AccountsReceivable::updateOrCreate(['sale_id' => $sales['completed']->id], ['client_id' => $sales['completed']->client_id, 'total_amount' => $sales['completed']->total_amount, 'paid_amount' => (float) $sales['completed']->total_amount * 0.60, 'pending_amount' => (float) $sales['completed']->total_amount * 0.40, 'issued_at' => $sales['completed']->sale_date, 'due_at' => now()->addDays(8)->toDateString(), 'status' => FinancialAccountStatusEnum::PARTIAL->value]);
        $receivable->payments()->updateOrCreate(['reference' => 'COL-DEMO-0001'], ['amount' => (float) $sales['completed']->total_amount * 0.60, 'paid_at' => now()->subDays(4)->toDateString(), 'created_by' => $this->users['Vendedor Demo'] ?? null, 'payment_method' => 'bank_transfer', 'notes' => 'Cobro parcial demo de cliente.']);
    }

    /** @param array<string, PurchaseOrder> $purchases @param array<string, Sale> $sales */
    private function seedNotifications(array $purchases, array $sales, TransferOrder $transfer, StockCount $stockCount): void
    {
        $userId = $this->users['Administrador Demo'] ?? User::query()->value('id');
        foreach ([
            ['purchase.received', NotificationCategoryEnum::Purchase, NotificationLevelEnum::Success, 'Compra demo recibida', 'La orden '.$purchases['received']->order_number.' fue recibida y valorizada.', '/purchases/'.$purchases['received']->id],
            ['sale.completed', NotificationCategoryEnum::Sale, NotificationLevelEnum::Success, 'Venta demo completada', 'La factura '.$sales['completed']->invoice_number.' genero salida de inventario.', '/sales/'.$sales['completed']->id],
            ['transfer.completed', NotificationCategoryEnum::Transfer, NotificationLevelEnum::Info, 'Transferencia demo completada', 'La transferencia '.$transfer->transfer_number.' fue recibida en destino.', '/transfers/'.$transfer->id],
            ['stock_count.adjusted', NotificationCategoryEnum::StockCount, NotificationLevelEnum::Warning, 'Conteo demo ajustado', 'El conteo '.$stockCount->number.' registro diferencias operativas.', '/stock-counts/'.$stockCount->id],
        ] as [$type, $category, $level, $title, $message, $url]) {
            Notification::updateOrCreate(['type' => $type, 'title' => $title], ['user_id' => $userId, 'category' => $category, 'level' => $level, 'message' => $message, 'data' => ['demo' => true], 'icon' => 'bell', 'action_url' => $url, 'is_read' => false]);
        }
    }

    /** @param array<string, PurchaseOrder> $purchases @param array<string, Sale> $sales */
    private function seedAudit(array $purchases, array $sales, TransferOrder $transfer): void
    {
        $userId = $this->users['Administrador Demo'] ?? User::query()->value('id');
        foreach ([
            ['purchase.received', 'purchases', PurchaseOrder::class, $purchases['received']->id, 'received', 'Recepcion demo de compra con actualizacion de stock.'],
            ['sale.completed', 'sales', Sale::class, $sales['completed']->id, 'completed', 'Venta demo completada con movimiento de inventario.'],
            ['transfer.completed', 'transfers', TransferOrder::class, $transfer->id, 'completed', 'Transferencia demo entre almacenes completada.'],
        ] as [$event, $module, $modelType, $modelId, $action, $description]) {
            AuditLog::firstOrCreate(['event' => $event, 'model_id' => $modelId], ['user_id' => $userId, 'module' => $module, 'model_type' => $modelType, 'action' => $action, 'old_values' => ['status' => 'pending'], 'new_values' => ['status' => $action], 'ip_address' => '127.0.0.1', 'user_agent' => 'InventoryPro Demo Seeder', 'url' => '/demo', 'method' => 'SEED', 'description' => $description]);
        }
    }

    private function refreshPurchaseTotals(PurchaseOrder $purchase): void
    {
        $subtotal = (float) $purchase->items()->sum('subtotal');
        $tax = $subtotal * 0.18;
        $purchase->update(['subtotal' => $subtotal, 'tax_percentage' => 18, 'tax_amount' => $tax, 'discount_percentage' => 0, 'discount_amount' => 0, 'shipping_cost' => 120, 'total_amount' => $subtotal + $tax + 120]);
    }

    private function refreshSaleTotals(Sale $sale): void
    {
        $subtotal = (float) $sale->items()->sum('subtotal');
        $tax = $subtotal * 0.18;
        $sale->update(['subtotal' => $subtotal, 'tax_percentage' => 18, 'tax_amount' => $tax, 'discount_percentage' => 0, 'discount_amount' => 0, 'total_amount' => $subtotal + $tax]);
    }
}
