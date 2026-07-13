<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class OperationsPaths
{
    // ───────────────────────────────────────
    // PurchaseOrders
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/purchases',
        summary: 'Listar órdenes de compra',
        operationId: 'purchaseOrdersIndex',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[supplier_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[payment_status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[date_from]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'filter[date_to]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista paginada de órdenes de compra',
                content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')
            ),
        ]
    )]
    public static function purchaseOrdersIndex(): void {}

    #[OA\Post(
        path: '/api/purchases',
        summary: 'Crear orden de compra',
        operationId: 'purchaseOrdersStore',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StorePurchaseOrderRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Orden de compra creada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'purchase_order', ref: '#/components/schemas/PurchaseOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function purchaseOrdersStore(): void {}

    #[OA\Get(
        path: '/api/purchases/{purchaseOrder}',
        summary: 'Mostrar detalle de orden de compra',
        operationId: 'purchaseOrdersShow',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'purchaseOrder', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalle de la orden de compra',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'purchase_order', ref: '#/components/schemas/PurchaseOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function purchaseOrdersShow(): void {}

    #[OA\Put(
        path: '/api/purchases/{purchaseOrder}',
        summary: 'Actualizar orden de compra',
        operationId: 'purchaseOrdersUpdate',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'purchaseOrder', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdatePurchaseOrderRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Orden de compra actualizada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'purchase_order', ref: '#/components/schemas/PurchaseOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function purchaseOrdersUpdate(): void {}

    #[OA\Delete(
        path: '/api/purchases/{purchaseOrder}',
        summary: 'Eliminar orden de compra',
        operationId: 'purchaseOrdersDestroy',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'purchaseOrder', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Orden de compra eliminada',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function purchaseOrdersDestroy(): void {}

    #[OA\Post(
        path: '/api/purchases/bulk-delete',
        summary: 'Eliminar múltiples órdenes de compra',
        operationId: 'purchaseOrdersBulkDelete',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string')),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Órdenes de compra eliminadas',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function purchaseOrdersBulkDelete(): void {}

    #[OA\Get(
        path: '/api/purchases/stats',
        summary: 'Estadísticas de órdenes de compra',
        operationId: 'purchaseOrdersStats',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Estadísticas de órdenes de compra',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'total', type: 'integer'),
                        new OA\Property(property: 'pending', type: 'integer'),
                        new OA\Property(property: 'completed', type: 'integer'),
                        new OA\Property(property: 'cancelled', type: 'integer'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function purchaseOrdersStats(): void {}

    #[OA\Post(
        path: '/api/purchases/{id}/receive',
        summary: 'Recibir items de orden de compra',
        operationId: 'purchaseOrdersReceive',
        tags: ['Órdenes de Compra'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        items: new OA\Items(
                            properties: [
                                new OA\Property(property: 'purchase_order_item_id', type: 'string'),
                                new OA\Property(property: 'received_quantity', type: 'integer'),
                            ],
                            type: 'object'
                        )
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Items recibidos',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'purchase_order', ref: '#/components/schemas/PurchaseOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function purchaseOrdersReceive(): void {}

    // ───────────────────────────────────────
    // Sales
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/sales',
        summary: 'Listar ventas',
        operationId: 'salesIndex',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[client_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[payment_status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[date_from]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'filter[date_to]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista paginada de ventas',
                content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')
            ),
        ]
    )]
    public static function salesIndex(): void {}

    #[OA\Post(
        path: '/api/sales',
        summary: 'Crear venta',
        operationId: 'salesStore',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreSaleRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Venta creada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'sale', ref: '#/components/schemas/Sale'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function salesStore(): void {}

    #[OA\Get(
        path: '/api/sales/{sale}',
        summary: 'Mostrar detalle de venta',
        operationId: 'salesShow',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'sale', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalle de la venta',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'sale', ref: '#/components/schemas/Sale'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function salesShow(): void {}

    #[OA\Put(
        path: '/api/sales/{sale}',
        summary: 'Actualizar venta',
        operationId: 'salesUpdate',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'sale', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateSaleRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Venta actualizada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'sale', ref: '#/components/schemas/Sale'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function salesUpdate(): void {}

    #[OA\Delete(
        path: '/api/sales/{sale}',
        summary: 'Eliminar venta',
        operationId: 'salesDestroy',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'sale', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Venta eliminada',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function salesDestroy(): void {}

    #[OA\Post(
        path: '/api/sales/bulk-delete',
        summary: 'Eliminar múltiples ventas',
        operationId: 'salesBulkDelete',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string')),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Ventas eliminadas',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function salesBulkDelete(): void {}

    #[OA\Get(
        path: '/api/sales/stats',
        summary: 'Estadísticas de ventas',
        operationId: 'salesStats',
        tags: ['Ventas'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Estadísticas de ventas',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'total', type: 'integer'),
                        new OA\Property(property: 'pending', type: 'integer'),
                        new OA\Property(property: 'completed', type: 'integer'),
                        new OA\Property(property: 'cancelled', type: 'integer'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function salesStats(): void {}

    // ───────────────────────────────────────
    // TransferOrders
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/transfers',
        summary: 'Listar transferencias',
        operationId: 'transferOrdersIndex',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[origin_warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[destination_warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista paginada de transferencias',
                content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')
            ),
        ]
    )]
    public static function transferOrdersIndex(): void {}

    #[OA\Post(
        path: '/api/transfers',
        summary: 'Crear transferencia',
        operationId: 'transferOrdersStore',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreTransferOrderRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Transferencia creada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'transfer', ref: '#/components/schemas/TransferOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function transferOrdersStore(): void {}

    #[OA\Get(
        path: '/api/transfers/{transfer}',
        summary: 'Mostrar detalle de transferencia',
        operationId: 'transferOrdersShow',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'transfer', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalle de la transferencia',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'transfer', ref: '#/components/schemas/TransferOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function transferOrdersShow(): void {}

    #[OA\Put(
        path: '/api/transfers/{transfer}',
        summary: 'Actualizar transferencia',
        operationId: 'transferOrdersUpdate',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'transfer', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateTransferOrderRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Transferencia actualizada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'transfer', ref: '#/components/schemas/TransferOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function transferOrdersUpdate(): void {}

    #[OA\Delete(
        path: '/api/transfers/{transfer}',
        summary: 'Eliminar transferencia',
        operationId: 'transferOrdersDestroy',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'transfer', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Transferencia eliminada',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function transferOrdersDestroy(): void {}

    #[OA\Post(
        path: '/api/transfers/bulk-delete',
        summary: 'Eliminar múltiples transferencias',
        operationId: 'transferOrdersBulkDelete',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string')),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Transferencias eliminadas',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function transferOrdersBulkDelete(): void {}

    #[OA\Post(
        path: '/api/transfers/{id}/restore',
        summary: 'Restaurar transferencia eliminada',
        operationId: 'transferOrdersRestore',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Transferencia restaurada',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'transfer', ref: '#/components/schemas/TransferOrder'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function transferOrdersRestore(): void {}

    #[OA\Get(
        path: '/api/transfers/stats',
        summary: 'Estadísticas de transferencias',
        operationId: 'transferOrdersStats',
        tags: ['Transferencias'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Estadísticas de transferencias',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'total', type: 'integer'),
                        new OA\Property(property: 'pending', type: 'integer'),
                        new OA\Property(property: 'completed', type: 'integer'),
                        new OA\Property(property: 'cancelled', type: 'integer'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function transferOrdersStats(): void {}

    // ───────────────────────────────────────
    // StockCounts
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/stock-counts',
        summary: 'Listar conteos físicos',
        operationId: 'stockCountsIndex',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista paginada de conteos físicos',
                content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')
            ),
        ]
    )]
    public static function stockCountsIndex(): void {}

    #[OA\Post(
        path: '/api/stock-counts',
        summary: 'Crear conteo físico',
        operationId: 'stockCountsStore',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreStockCountRequest')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Conteo físico creado',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'stock_count', ref: '#/components/schemas/StockCount'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function stockCountsStore(): void {}

    #[OA\Get(
        path: '/api/stock-counts/{stockCount}',
        summary: 'Mostrar detalle de conteo físico',
        operationId: 'stockCountsShow',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'stockCount', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detalle del conteo físico',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'stock_count', ref: '#/components/schemas/StockCount'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function stockCountsShow(): void {}

    #[OA\Put(
        path: '/api/stock-counts/{stockCount}',
        summary: 'Actualizar conteo físico',
        operationId: 'stockCountsUpdate',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'stockCount', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateStockCountRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conteo físico actualizado',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'stock_count', ref: '#/components/schemas/StockCount'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function stockCountsUpdate(): void {}

    #[OA\Delete(
        path: '/api/stock-counts/{stockCount}',
        summary: 'Eliminar conteo físico',
        operationId: 'stockCountsDestroy',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'stockCount', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conteo físico eliminado',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function stockCountsDestroy(): void {}

    #[OA\Post(
        path: '/api/stock-counts/bulk-delete',
        summary: 'Eliminar múltiples conteos físicos',
        operationId: 'stockCountsBulkDelete',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string')),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conteos físicos eliminados',
                content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')
            ),
        ]
    )]
    public static function stockCountsBulkDelete(): void {}

    #[OA\Post(
        path: '/api/stock-counts/{id}/restore',
        summary: 'Restaurar conteo físico eliminado',
        operationId: 'stockCountsRestore',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Conteo físico restaurado',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'stock_count', ref: '#/components/schemas/StockCount'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function stockCountsRestore(): void {}

    #[OA\Post(
        path: '/api/stock-counts/{id}/adjust',
        summary: 'Ajustar inventario desde conteo físico',
        operationId: 'stockCountsAdjust',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Inventario ajustado',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'stock_count', ref: '#/components/schemas/StockCount'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function stockCountsAdjust(): void {}

    #[OA\Get(
        path: '/api/stock-counts/stats',
        summary: 'Estadísticas de conteos físicos',
        operationId: 'stockCountsStats',
        tags: ['Conteos Físicos'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Estadísticas de conteos físicos',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'total', type: 'integer'),
                        new OA\Property(property: 'pending', type: 'integer'),
                        new OA\Property(property: 'completed', type: 'integer'),
                        new OA\Property(property: 'cancelled', type: 'integer'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public static function stockCountsStats(): void {}
}
