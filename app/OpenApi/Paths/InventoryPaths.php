<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class InventoryPaths
{
    // ───────────────────────────────────────
    // Warehouses
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/warehouses',
        summary: 'Listar almacenes',
        operationId: 'warehousesIndex',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[name]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[code]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de almacenes', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'No autorizado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehousesIndex(): void {}

    #[OA\Post(
        path: '/api/warehouses',
        summary: 'Crear almacén',
        operationId: 'warehousesStore',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreWarehouseRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Almacén creado', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehousesStore(): void {}

    #[OA\Get(
        path: '/api/warehouses/{warehouse}',
        summary: 'Mostrar detalle del almacén',
        operationId: 'warehousesShow',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'warehouse', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del almacén', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse'),
            ], type: 'object')),
            new OA\Response(response: 404, description: 'Almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehousesShow(): void {}

    #[OA\Put(
        path: '/api/warehouses/{warehouse}',
        summary: 'Actualizar almacén',
        operationId: 'warehousesUpdate',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'warehouse', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateWarehouseRequest')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Almacén actualizado', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehousesUpdate(): void {}

    #[OA\Delete(
        path: '/api/warehouses/{warehouse}',
        summary: 'Eliminar almacén',
        operationId: 'warehousesDestroy',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'warehouse', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Almacén eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 404, description: 'Almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehousesDestroy(): void {}

    #[OA\Get(
        path: '/api/warehouses/stats',
        summary: 'Estadísticas de almacenes',
        operationId: 'warehousesStats',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas de almacenes', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'total_warehouses', type: 'integer'),
                new OA\Property(property: 'active_warehouses', type: 'integer'),
                new OA\Property(property: 'inactive_warehouses', type: 'integer'),
                new OA\Property(property: 'main_warehouses', type: 'integer'),
            ], type: 'object')),
        ]
    )]
    public static function warehousesStats(): void {}

    #[OA\Post(
        path: '/api/warehouses/bulk-delete',
        summary: 'Eliminar múltiples almacenes',
        operationId: 'warehousesBulkDelete',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'))], type: 'object')),
        responses: [new OA\Response(response: 200, description: 'Almacenes eliminados', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse'))]
    )]
    public static function warehousesBulkDelete(): void {}

    #[OA\Post(
        path: '/api/warehouses/{id}/restore',
        summary: 'Restaurar almacén eliminado',
        operationId: 'warehousesRestore',
        tags: ['Almacenes'],
        security: [['sanctum' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 200, description: 'Almacén restaurado')]
    )]
    public static function warehousesRestore(): void {}

    // ───────────────────────────────────────
    // WarehouseProducts (Inventory Stock)
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/warehouse-products',
        summary: 'Listar productos en almacén',
        operationId: 'warehouseProductsIndex',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'filter[product_id]', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'filter[min_stock]', in: 'query', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de productos en almacén', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'No autorizado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsIndex(): void {}

    #[OA\Post(
        path: '/api/warehouse-products',
        summary: 'Asignar producto a almacén',
        operationId: 'warehouseProductsStore',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreWarehouseProductRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Producto asignado al almacén', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'warehouse_product', ref: '#/components/schemas/WarehouseProduct'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsStore(): void {}

    #[OA\Get(
        path: '/api/warehouse-products/{warehouseProduct}',
        summary: 'Mostrar detalle del producto en almacén',
        operationId: 'warehouseProductsShow',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'warehouseProduct', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del producto en almacén', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'warehouse_product', ref: '#/components/schemas/WarehouseProduct'),
            ], type: 'object')),
            new OA\Response(response: 404, description: 'Producto en almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsShow(): void {}

    #[OA\Put(
        path: '/api/warehouse-products/{warehouseProduct}',
        summary: 'Actualizar producto en almacén',
        operationId: 'warehouseProductsUpdate',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'warehouseProduct', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateWarehouseProductRequest')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Producto en almacén actualizado', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'warehouse_product', ref: '#/components/schemas/WarehouseProduct'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Producto en almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsUpdate(): void {}

    #[OA\Delete(
        path: '/api/warehouse-products/{warehouseProduct}',
        summary: 'Eliminar producto en almacén',
        operationId: 'warehouseProductsDestroy',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'warehouseProduct', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto en almacén eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 404, description: 'Producto en almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsDestroy(): void {}

    #[OA\Post(
        path: '/api/warehouse-products/bulk-delete',
        summary: 'Eliminar múltiples productos en almacén',
        operationId: 'warehouseProductsBulkDelete',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid')),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Productos eliminados masivamente', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'deleted', type: 'integer'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsBulkDelete(): void {}

    #[OA\Get(
        path: '/api/warehouse-products/stats',
        summary: 'Estadísticas de inventario en almacenes',
        operationId: 'warehouseProductsStats',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas de inventario', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'total_products', type: 'integer'),
                new OA\Property(property: 'total_quantity', type: 'integer'),
                new OA\Property(property: 'low_stock_products', type: 'integer'),
                new OA\Property(property: 'out_of_stock_products', type: 'integer'),
            ], type: 'object')),
        ]
    )]
    public static function warehouseProductsStats(): void {}

    #[OA\Post(
        path: '/api/warehouse-products/{id}/restore',
        summary: 'Restaurar producto en almacén eliminado',
        operationId: 'warehouseProductsRestore',
        tags: ['Inventario'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto en almacén restaurado', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'warehouse_product', ref: '#/components/schemas/WarehouseProduct'),
            ], type: 'object')),
            new OA\Response(response: 404, description: 'Producto en almacén no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function warehouseProductsRestore(): void {}

    // ───────────────────────────────────────
    // InventoryMovements
    // ───────────────────────────────────────

    #[OA\Get(
        path: '/api/inventory-movements',
        summary: 'Listar movimientos de inventario',
        operationId: 'inventoryMovementsIndex',
        tags: ['Movimientos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'filter[product_id]', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'filter[movement_type]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[date_from]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'filter[date_to]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de movimientos de inventario', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'No autorizado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function inventoryMovementsIndex(): void {}

    #[OA\Post(
        path: '/api/inventory-movements',
        summary: 'Crear movimiento de inventario (entrada/salida manual)',
        operationId: 'inventoryMovementsStore',
        tags: ['Movimientos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreInventoryMovementRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Movimiento de inventario creado', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'movement', ref: '#/components/schemas/InventoryMovement'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function inventoryMovementsStore(): void {}

    #[OA\Get(
        path: '/api/inventory-movements/{inventory_movement}',
        summary: 'Mostrar detalle del movimiento de inventario',
        operationId: 'inventoryMovementsShow',
        tags: ['Movimientos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'inventory_movement', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del movimiento de inventario', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'movement', ref: '#/components/schemas/InventoryMovement'),
            ], type: 'object')),
            new OA\Response(response: 404, description: 'Movimiento no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function inventoryMovementsShow(): void {}

    #[OA\Get(
        path: '/api/inventory-movements/stats',
        summary: 'Estadísticas de movimientos de inventario',
        operationId: 'inventoryMovementsStats',
        tags: ['Movimientos'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas de movimientos', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'total_movements', type: 'integer'),
                new OA\Property(property: 'total_entries', type: 'integer'),
                new OA\Property(property: 'total_exits', type: 'integer'),
                new OA\Property(property: 'total_adjustments', type: 'integer'),
            ], type: 'object')),
        ]
    )]
    public static function inventoryMovementsStats(): void {}
}
