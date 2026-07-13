<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class SynchronizedPaths
{
    #[OA\Get(path: '/api/ping', summary: 'Verificar disponibilidad de la API', operationId: 'apiPing', tags: ['Sistema'], security: [], responses: [new OA\Response(response: 200, description: 'API funcionando')])]
    public static function ping(): void {}

    #[OA\Get(path: '/api/kardex', summary: 'Listar kardex', operationId: 'kardexIndex', tags: ['Inventario'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Lista de kardex', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse'))])]
    public static function kardexIndex(): void {}

    #[OA\Get(path: '/api/kardex/stats', summary: 'Estadísticas de kardex', operationId: 'kardexStats', tags: ['Inventario'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Estadísticas de kardex', content: new OA\JsonContent(type: 'object'))])]
    public static function kardexStats(): void {}

    #[OA\Get(path: '/api/kardex/export', summary: 'Exportar kardex', operationId: 'kardexExport', tags: ['Inventario'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Archivo exportado')])]
    public static function kardexExport(): void {}

    #[OA\Get(path: '/api/kardex/product/{product}', summary: 'Kardex por producto', operationId: 'kardexProduct', tags: ['Inventario'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Kardex por producto')])]
    public static function kardexProduct(): void {}

    #[OA\Get(path: '/api/kardex/warehouse/{warehouse}', summary: 'Kardex por almacén', operationId: 'kardexWarehouse', tags: ['Inventario'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'warehouse', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Kardex por almacén')])]
    public static function kardexWarehouse(): void {}

    #[OA\Get(path: '/api/kardex/product/{product}/warehouse/{warehouse}', summary: 'Kardex por producto y almacén', operationId: 'kardexProductWarehouse', tags: ['Inventario'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')), new OA\Parameter(name: 'warehouse', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Kardex por producto y almacén')])]
    public static function kardexProductWarehouse(): void {}

    #[OA\Get(path: '/api/accounts-payable/stats', summary: 'Estadísticas de cuentas por pagar', operationId: 'accountsPayableStats', tags: ['Cuentas por Pagar'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Estadísticas', content: new OA\JsonContent(type: 'object'))])]
    public static function accountsPayableStats(): void {}

    #[OA\Post(path: '/api/accounts-payable/bulk-delete', summary: 'Eliminar múltiples cuentas por pagar', operationId: 'accountsPayableBulkDelete', tags: ['Cuentas por Pagar'], security: [['sanctum' => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'))], type: 'object')), responses: [new OA\Response(response: 200, description: 'Cuentas eliminadas')])]
    public static function accountsPayableBulkDelete(): void {}

    #[OA\Post(path: '/api/accounts-payable/{id}/restore', summary: 'Restaurar cuenta por pagar', operationId: 'accountsPayableRestore', tags: ['Cuentas por Pagar'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Cuenta restaurada')])]
    public static function accountsPayableRestore(): void {}

    #[OA\Post(path: '/api/accounts-payable/{accountsPayable}/mark-paid', summary: 'Marcar cuenta por pagar como pagada', operationId: 'accountsPayableMarkPaid', tags: ['Cuentas por Pagar'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'accountsPayable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Cuenta marcada como pagada')])]
    public static function accountsPayableMarkPaid(): void {}

    #[OA\Get(path: '/api/accounts-receivable/stats', summary: 'Estadísticas de cuentas por cobrar', operationId: 'accountsReceivableStats', tags: ['Cuentas por Cobrar'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Estadísticas', content: new OA\JsonContent(type: 'object'))])]
    public static function accountsReceivableStats(): void {}

    #[OA\Post(path: '/api/accounts-receivable/bulk-delete', summary: 'Eliminar múltiples cuentas por cobrar', operationId: 'accountsReceivableBulkDelete', tags: ['Cuentas por Cobrar'], security: [['sanctum' => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'))], type: 'object')), responses: [new OA\Response(response: 200, description: 'Cuentas eliminadas')])]
    public static function accountsReceivableBulkDelete(): void {}

    #[OA\Post(path: '/api/accounts-receivable/{id}/restore', summary: 'Restaurar cuenta por cobrar', operationId: 'accountsReceivableRestore', tags: ['Cuentas por Cobrar'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Cuenta restaurada')])]
    public static function accountsReceivableRestore(): void {}

    #[OA\Post(path: '/api/accounts-receivable/{accountsReceivable}/mark-paid', summary: 'Marcar cuenta por cobrar como pagada', operationId: 'accountsReceivableMarkPaid', tags: ['Cuentas por Cobrar'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'accountsReceivable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Cuenta marcada como pagada')])]
    public static function accountsReceivableMarkPaid(): void {}

    #[OA\Get(path: '/api/audit-logs/stats', summary: 'Estadísticas de auditoría', operationId: 'auditLogsStats', tags: ['Auditoría'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Estadísticas de auditoría', content: new OA\JsonContent(type: 'object'))])]
    public static function auditLogsStats(): void {}

    #[OA\Get(path: '/api/audit-logs/export', summary: 'Exportar auditoría', operationId: 'auditLogsExport', tags: ['Auditoría'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Archivo exportado')])]
    public static function auditLogsExport(): void {}

    #[OA\Get(path: '/api/permissions', summary: 'Listar permisos', operationId: 'permissionsIndex', tags: ['Roles'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Lista de permisos', content: new OA\JsonContent(type: 'object'))])]
    public static function permissionsIndex(): void {}

    #[OA\Get(path: '/api/reports/profit-loss', summary: 'Reporte de pérdidas y ganancias', operationId: 'reportProfitLoss', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de pérdidas y ganancias')])]
    public static function reportProfitLoss(): void {}

    #[OA\Get(path: '/api/reports/stock-valuation', summary: 'Reporte de valuación de stock', operationId: 'legacyReportStockValuation', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de valuación')])]
    public static function reportStockValuation(): void {}

    #[OA\Get(path: '/api/reports/low-stock', summary: 'Reporte de bajo stock', operationId: 'legacyReportLowStock', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de bajo stock')])]
    public static function reportLowStock(): void {}

    #[OA\Get(path: '/api/reports/movements', summary: 'Reporte de movimientos', operationId: 'legacyReportMovements', tags: ['Reportes'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Reporte de movimientos')])]
    public static function reportMovements(): void {}

    #[OA\Post(path: '/api/reports/export', summary: 'Exportar reporte legacy', operationId: 'legacyReportExport', tags: ['Reportes'], security: [['sanctum' => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object')), responses: [new OA\Response(response: 200, description: 'Archivo exportado')])]
    public static function legacyReportExport(): void {}

    #[OA\Post(path: '/api/notifications/delete-all-read', summary: 'Eliminar todas las notificaciones leídas', operationId: 'notificationsDeleteAllRead', tags: ['Notificaciones'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Notificaciones leídas eliminadas')])]
    public static function notificationsDeleteAllRead(): void {}
}
