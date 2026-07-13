<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class ReportCenterPaths
{
    #[OA\Get(
        path: '/api/reports',
        summary: 'Centro de reportes empresariales',
        operationId: 'reportCenterIndex',
        tags: ['Reportes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'date_from', in: 'query', schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-01-01'),
            new OA\Parameter(name: 'date_to', in: 'query', schema: new OA\Schema(type: 'string', format: 'date'), example: '2026-12-31'),
            new OA\Parameter(name: 'product_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'category_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'warehouse_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'supplier_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'client_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'user_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'status', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'type', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Resumen del centro de reportes', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterOverview')], type: 'object')),
            new OA\Response(response: 403, description: 'Sin permiso', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public static function index(): void {}

    #[OA\Get(path: '/api/reports/inventory', summary: 'Reporte de inventario', operationId: 'reportInventory', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de inventario', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function inventory(): void {}

    #[OA\Get(path: '/api/reports/purchases', summary: 'Reporte de compras', operationId: 'reportPurchases', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de compras', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function purchases(): void {}

    #[OA\Get(path: '/api/reports/sales', summary: 'Reporte de ventas', operationId: 'reportSales', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de ventas', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function sales(): void {}

    #[OA\Get(path: '/api/reports/transfers', summary: 'Reporte de transferencias', operationId: 'reportTransfers', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de transferencias', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function transfers(): void {}

    #[OA\Get(path: '/api/reports/stock-counts', summary: 'Reporte de conteos físicos', operationId: 'reportStockCounts', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de conteos físicos', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function stockCounts(): void {}

    #[OA\Get(path: '/api/reports/customer-returns', summary: 'Reporte de devoluciones de clientes', operationId: 'reportCustomerReturns', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de devoluciones de clientes', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function customerReturns(): void {}

    #[OA\Get(path: '/api/reports/supplier-returns', summary: 'Reporte de devoluciones de proveedores', operationId: 'reportSupplierReturns', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de devoluciones de proveedores', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function supplierReturns(): void {}

    #[OA\Get(path: '/api/reports/kardex', summary: 'Reporte Kardex', operationId: 'reportKardex', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte Kardex', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function kardex(): void {}

    #[OA\Get(path: '/api/reports/accounts-payable', summary: 'Reporte de cuentas por pagar', operationId: 'reportAccountsPayable', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de cuentas por pagar', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function accountsPayable(): void {}

    #[OA\Get(path: '/api/reports/accounts-receivable', summary: 'Reporte de cuentas por cobrar', operationId: 'reportAccountsReceivable', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de cuentas por cobrar', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function accountsReceivable(): void {}

    #[OA\Get(path: '/api/reports/activity', summary: 'Reporte de actividad, auditoría y notificaciones', operationId: 'reportActivity', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de actividad', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/ReportCenterReport')], type: 'object'))])]
    public static function activity(): void {}

    #[OA\Get(path: '/api/reports/export', summary: 'Exportar reporte', operationId: 'reportExport', tags: ['Reportes'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'report', in: 'query', required: true, schema: new OA\Schema(type: 'string', enum: ['inventory', 'purchases', 'sales', 'transfers', 'stock-counts', 'customer-returns', 'supplier-returns', 'kardex', 'accounts-payable', 'accounts-receivable', 'activity', 'profit-loss']), example: 'inventory'), new OA\Parameter(name: 'format', in: 'query', required: true, schema: new OA\Schema(type: 'string', enum: ['csv', 'xlsx', 'pdf']), example: 'pdf')], responses: [new OA\Response(response: 200, description: 'Archivo exportado en CSV, XLSX o PDF'), new OA\Response(response: 403, description: 'Sin permiso', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'))])]
    public static function export(): void {}
}
