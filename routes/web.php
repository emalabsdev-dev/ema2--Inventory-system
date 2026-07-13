<?php

use App\Http\Controllers\Api\AccountsPayableController;
use App\Http\Controllers\Api\AccountsReceivableController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\ClientsController;
use App\Http\Controllers\Api\CustomerReturnsController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\InventoryMovementsController;
use App\Http\Controllers\Api\KardexController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PermissionsController;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\PurchaseOrdersController;
use App\Http\Controllers\Api\ReportCenterController;
use App\Http\Controllers\Api\ReportsController;
use App\Http\Controllers\Api\RolesController;
use App\Http\Controllers\Api\SalesController;
use App\Http\Controllers\Api\StockCountsController;
use App\Http\Controllers\Api\SupplierReturnsController;
use App\Http\Controllers\Api\SuppliersController;
use App\Http\Controllers\Api\SystemSettingsController;
use App\Http\Controllers\Api\TransferOrdersController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\WarehouseProductsController;
use App\Http\Controllers\Api\WarehousesController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
})->name('health');

Route::prefix('api')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:auth');

    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
        ->middleware('throttle:auth');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:auth');

    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);

        Route::get('dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('dashboard/charts', [DashboardController::class, 'charts']);
        Route::get('dashboard/activity', [DashboardController::class, 'activity']);
        Route::get('dashboard/top-products', [DashboardController::class, 'topProducts']);
        Route::get('dashboard/top-warehouses', [DashboardController::class, 'topWarehouses']);
        Route::get('dashboard/financial', [DashboardController::class, 'financial']);
        Route::get('dashboard/inventory', [DashboardController::class, 'inventory']);
        Route::get('dashboard', [DashboardController::class, 'index']);

        Route::apiResource('users', UsersController::class);
        Route::apiResource('roles', RolesController::class);
        Route::apiResource('categories', CategoriesController::class);
        Route::get('products/stats', [ProductsController::class, 'stats']);
        Route::post('products/import', [ProductsController::class, 'import']);
        Route::get('products/export', [ProductsController::class, 'export']);
        Route::post('products/bulk-delete', [ProductsController::class, 'bulkDelete']);
        Route::post('products/{id}/restore', [ProductsController::class, 'restore']);
        Route::apiResource('products', ProductsController::class);
        Route::get('warehouses/stats', [WarehousesController::class, 'stats']);
        Route::post('warehouses/bulk-delete', [WarehousesController::class, 'bulkDelete']);
        Route::post('warehouses/{id}/restore', [WarehousesController::class, 'restore']);
        Route::apiResource('warehouses', WarehousesController::class);
        Route::get('warehouse-products/stats', [WarehouseProductsController::class, 'stats']);
        Route::post('warehouse-products/bulk-delete', [WarehouseProductsController::class, 'bulkDelete']);
        Route::post('warehouse-products/{id}/restore', [WarehouseProductsController::class, 'restore']);
        Route::apiResource('warehouse-products', WarehouseProductsController::class)->parameters(['warehouse-products' => 'warehouseProduct']);
        Route::get('inventory-movements/stats', [InventoryMovementsController::class, 'stats']);
        Route::apiResource('inventory-movements', InventoryMovementsController::class)->only(['index', 'store', 'show']);
        Route::get('kardex/stats', [KardexController::class, 'stats']);
        Route::get('kardex/export', [KardexController::class, 'export']);
        Route::get('kardex/product/{product}/warehouse/{warehouse}', [KardexController::class, 'productWarehouse']);
        Route::get('kardex/product/{product}', [KardexController::class, 'product']);
        Route::get('kardex/warehouse/{warehouse}', [KardexController::class, 'warehouse']);
        Route::get('kardex', [KardexController::class, 'index']);
        Route::get('clients/stats', [ClientsController::class, 'stats']);
        Route::post('clients/bulk-delete', [ClientsController::class, 'bulkDelete']);
        Route::get('clients/export', [ClientsController::class, 'export']);
        Route::apiResource('clients', ClientsController::class);
        Route::get('suppliers/stats', [SuppliersController::class, 'stats']);
        Route::apiResource('suppliers', SuppliersController::class);
        Route::get('purchases/stats', [PurchaseOrdersController::class, 'stats']);
        Route::post('purchases/bulk-delete', [PurchaseOrdersController::class, 'bulkDelete']);
        Route::post('purchases/{id}/receive', [PurchaseOrdersController::class, 'receive']);
        Route::apiResource('purchases', PurchaseOrdersController::class)->parameters(['purchases' => 'purchaseOrder']);
        Route::get('sales/stats', [SalesController::class, 'stats']);
        Route::post('sales/bulk-delete', [SalesController::class, 'bulkDelete']);
        Route::apiResource('sales', SalesController::class);
        Route::get('transfers/stats', [TransferOrdersController::class, 'stats']);
        Route::post('transfers/bulk-delete', [TransferOrdersController::class, 'bulkDelete']);
        Route::post('transfers/{id}/restore', [TransferOrdersController::class, 'restore']);
        Route::apiResource('transfers', TransferOrdersController::class)->parameters(['transfers' => 'transfer']);
        Route::get('stock-counts/stats', [StockCountsController::class, 'stats']);
        Route::post('stock-counts/bulk-delete', [StockCountsController::class, 'bulkDelete']);
        Route::post('stock-counts/{id}/restore', [StockCountsController::class, 'restore']);
        Route::post('stock-counts/{id}/adjust', [StockCountsController::class, 'adjust']);
        Route::apiResource('stock-counts', StockCountsController::class)->parameters(['stock-counts' => 'stockCount']);
        Route::get('customer-returns/stats', [CustomerReturnsController::class, 'stats']);
        Route::post('customer-returns/bulk-delete', [CustomerReturnsController::class, 'bulkDelete']);
        Route::post('customer-returns/{id}/restore', [CustomerReturnsController::class, 'restore']);
        Route::post('customer-returns/{id}/complete', [CustomerReturnsController::class, 'complete']);
        Route::apiResource('customer-returns', CustomerReturnsController::class)->parameters(['customer-returns' => 'customerReturn']);
        Route::get('supplier-returns/stats', [SupplierReturnsController::class, 'stats']);
        Route::post('supplier-returns/bulk-delete', [SupplierReturnsController::class, 'bulkDelete']);
        Route::post('supplier-returns/{id}/restore', [SupplierReturnsController::class, 'restore']);
        Route::post('supplier-returns/{id}/complete', [SupplierReturnsController::class, 'complete']);
        Route::apiResource('supplier-returns', SupplierReturnsController::class)->parameters(['supplier-returns' => 'supplierReturn']);
        Route::get('accounts-receivable/stats', [AccountsReceivableController::class, 'stats']);
        Route::post('accounts-receivable/bulk-delete', [AccountsReceivableController::class, 'bulkDelete']);
        Route::post('accounts-receivable/{id}/restore', [AccountsReceivableController::class, 'restore']);
        Route::post('accounts-receivable/{accountsReceivable}/payments', [AccountsReceivableController::class, 'pay']);
        Route::post('accounts-receivable/{accountsReceivable}/mark-paid', [AccountsReceivableController::class, 'markPaid']);
        Route::apiResource('accounts-receivable', AccountsReceivableController::class)->parameters(['accounts-receivable' => 'accountsReceivable']);
        Route::get('accounts-payable/stats', [AccountsPayableController::class, 'stats']);
        Route::post('accounts-payable/bulk-delete', [AccountsPayableController::class, 'bulkDelete']);
        Route::post('accounts-payable/{id}/restore', [AccountsPayableController::class, 'restore']);
        Route::post('accounts-payable/{accountsPayable}/payments', [AccountsPayableController::class, 'pay']);
        Route::post('accounts-payable/{accountsPayable}/mark-paid', [AccountsPayableController::class, 'markPaid']);
        Route::apiResource('accounts-payable', AccountsPayableController::class)->parameters(['accounts-payable' => 'accountsPayable']);
        Route::get('reports/export', [ReportCenterController::class, 'export']);
        Route::get('reports/inventory', [ReportCenterController::class, 'inventory']);
        Route::get('reports/purchases', [ReportCenterController::class, 'purchases']);
        Route::get('reports/sales', [ReportCenterController::class, 'sales']);
        Route::get('reports/transfers', [ReportCenterController::class, 'transfers']);
        Route::get('reports/stock-counts', [ReportCenterController::class, 'stockCounts']);
        Route::get('reports/customer-returns', [ReportCenterController::class, 'customerReturns']);
        Route::get('reports/supplier-returns', [ReportCenterController::class, 'supplierReturns']);
        Route::get('reports/kardex', [ReportCenterController::class, 'kardex']);
        Route::get('reports/accounts-payable', [ReportCenterController::class, 'accountsPayable']);
        Route::get('reports/accounts-receivable', [ReportCenterController::class, 'accountsReceivable']);
        Route::get('reports/activity', [ReportCenterController::class, 'activity']);
        Route::get('reports/profit-loss', [ReportCenterController::class, 'profitLoss']);
        Route::get('reports', [ReportCenterController::class, 'index']);
        Route::get('reports/stock-valuation', [ReportsController::class, 'stockValuation']);
        Route::get('reports/low-stock', [ReportsController::class, 'lowStock']);
        Route::get('reports/movements', [ReportsController::class, 'movements']);
        Route::post('reports/export', [ReportsController::class, 'export']);
        Route::get('audit-logs/stats', [AuditLogController::class, 'stats']);
        Route::get('audit-logs/export', [AuditLogController::class, 'export']);
        Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show']);
        Route::get('audit-logs', [AuditLogController::class, 'index']);
        Route::get('permissions', [PermissionsController::class, 'index']);

        Route::get('documents/{documentType}/{documentId}/attachments', [DocumentController::class, 'attachments']);
        Route::post('documents/{documentType}/{documentId}/attachments', [DocumentController::class, 'storeAttachment']);
        Route::get('documents/{documentType}/{documentId}/timeline', [DocumentController::class, 'timeline']);
        Route::get('document-attachments/{attachment}/download', [DocumentController::class, 'download']);
        Route::get('document-attachments/{attachment}/preview', [DocumentController::class, 'preview']);
        Route::delete('document-attachments/{attachment}', [DocumentController::class, 'deleteAttachment']);

        Route::get('settings/stats', [SystemSettingsController::class, 'stats']);
        Route::post('settings/{id}/restore', [SystemSettingsController::class, 'restore']);
        Route::apiResource('settings', SystemSettingsController::class)->parameters(['settings' => 'systemSetting']);

        Route::get('notifications/stats', [NotificationController::class, 'stats']);
        Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
        Route::get('notifications/export', [NotificationController::class, 'export']);
        Route::patch('notifications/{id}/mark-read', [NotificationController::class, 'markAsRead']);
        Route::patch('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::delete('notifications/bulk', [NotificationController::class, 'bulkDelete']);
        Route::post('notifications/delete-all-read', [NotificationController::class, 'deleteAllRead']);
        Route::post('notifications', [NotificationController::class, 'store']);
        Route::get('notifications/{notification}', [NotificationController::class, 'show']);
        Route::delete('notifications/{notification}', [NotificationController::class, 'destroy']);
        Route::get('notifications', [NotificationController::class, 'index']);
    });
});

Route::get('/{any?}', function () {
    return view('app');
})->where('any', '.*');
