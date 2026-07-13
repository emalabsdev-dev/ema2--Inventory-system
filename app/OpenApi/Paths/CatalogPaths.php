<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class CatalogPaths
{
    #[OA\Get(
        path: '/api/products',
        summary: 'Listar productos',
        operationId: 'productsIndex',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[name]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[sku]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[category_id]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de productos', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function productsIndex(): void {}

    #[OA\Post(
        path: '/api/products',
        summary: 'Crear producto',
        operationId: 'productsStore',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreProductRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Producto creado', content: new OA\JsonContent(ref: '#/components/schemas/Product')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function productsStore(): void {}

    #[OA\Get(
        path: '/api/products/{product}',
        summary: 'Mostrar producto',
        operationId: 'productsShow',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del producto', content: new OA\JsonContent(ref: '#/components/schemas/Product')),
        ]
    )]
    public static function productsShow(): void {}

    #[OA\Put(
        path: '/api/products/{product}',
        summary: 'Actualizar producto',
        operationId: 'productsUpdate',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateProductRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Producto actualizado', content: new OA\JsonContent(ref: '#/components/schemas/Product')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function productsUpdate(): void {}

    #[OA\Delete(
        path: '/api/products/{product}',
        summary: 'Eliminar producto',
        operationId: 'productsDestroy',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function productsDestroy(): void {}

    #[OA\Post(
        path: '/api/products/bulk-delete',
        summary: 'Eliminar múltiples productos',
        operationId: 'productsBulkDelete',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'))], type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Productos eliminados', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function productsBulkDelete(): void {}

    #[OA\Post(
        path: '/api/products/{id}/restore',
        summary: 'Restaurar producto',
        operationId: 'productsRestore',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Producto restaurado', content: new OA\JsonContent(ref: '#/components/schemas/Product')),
        ]
    )]
    public static function productsRestore(): void {}

    #[OA\Get(
        path: '/api/products/stats',
        summary: 'Estadísticas de productos',
        operationId: 'productsStats',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas de productos', content: new OA\JsonContent(type: 'object')),
        ]
    )]
    public static function productsStats(): void {}

    #[OA\Get(
        path: '/api/products/export',
        summary: 'Exportar productos',
        operationId: 'productsExport',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Archivo exportado'),
        ]
    )]
    public static function productsExport(): void {}

    #[OA\Post(
        path: '/api/products/import',
        summary: 'Importar productos',
        operationId: 'productsImport',
        tags: ['Productos'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'products', type: 'array', items: new OA\Items(type: 'object'))], type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Importación completada', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function productsImport(): void {}

    #[OA\Get(
        path: '/api/categories',
        summary: 'Listar categorías',
        operationId: 'categoriesIndex',
        tags: ['Categorías'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[name]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de categorías', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function categoriesIndex(): void {}

    #[OA\Post(
        path: '/api/categories',
        summary: 'Crear categoría',
        operationId: 'categoriesStore',
        tags: ['Categorías'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreCategoryRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Categoría creada', content: new OA\JsonContent(ref: '#/components/schemas/Category')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function categoriesStore(): void {}

    #[OA\Get(
        path: '/api/categories/{category}',
        summary: 'Mostrar categoría',
        operationId: 'categoriesShow',
        tags: ['Categorías'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle de la categoría', content: new OA\JsonContent(ref: '#/components/schemas/Category')),
        ]
    )]
    public static function categoriesShow(): void {}

    #[OA\Put(
        path: '/api/categories/{category}',
        summary: 'Actualizar categoría',
        operationId: 'categoriesUpdate',
        tags: ['Categorías'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateCategoryRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Categoría actualizada', content: new OA\JsonContent(ref: '#/components/schemas/Category')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function categoriesUpdate(): void {}

    #[OA\Delete(
        path: '/api/categories/{category}',
        summary: 'Eliminar categoría',
        operationId: 'categoriesDestroy',
        tags: ['Categorías'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Categoría eliminada', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function categoriesDestroy(): void {}

    #[OA\Get(
        path: '/api/suppliers',
        summary: 'Listar proveedores',
        operationId: 'suppliersIndex',
        tags: ['Proveedores'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[name]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[email]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de proveedores', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function suppliersIndex(): void {}

    #[OA\Post(
        path: '/api/suppliers',
        summary: 'Crear proveedor',
        operationId: 'suppliersStore',
        tags: ['Proveedores'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreSupplierRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Proveedor creado', content: new OA\JsonContent(ref: '#/components/schemas/Supplier')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function suppliersStore(): void {}

    #[OA\Get(
        path: '/api/suppliers/{supplier}',
        summary: 'Mostrar proveedor',
        operationId: 'suppliersShow',
        tags: ['Proveedores'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del proveedor', content: new OA\JsonContent(ref: '#/components/schemas/Supplier')),
        ]
    )]
    public static function suppliersShow(): void {}

    #[OA\Put(
        path: '/api/suppliers/{supplier}',
        summary: 'Actualizar proveedor',
        operationId: 'suppliersUpdate',
        tags: ['Proveedores'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSupplierRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Proveedor actualizado', content: new OA\JsonContent(ref: '#/components/schemas/Supplier')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function suppliersUpdate(): void {}

    #[OA\Delete(
        path: '/api/suppliers/{supplier}',
        summary: 'Eliminar proveedor',
        operationId: 'suppliersDestroy',
        tags: ['Proveedores'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Proveedor eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function suppliersDestroy(): void {}

    #[OA\Get(
        path: '/api/suppliers/stats',
        summary: 'Estadísticas de proveedores',
        operationId: 'suppliersStats',
        tags: ['Proveedores'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas de proveedores', content: new OA\JsonContent(type: 'object')),
        ]
    )]
    public static function suppliersStats(): void {}

    #[OA\Get(
        path: '/api/clients',
        summary: 'Listar clientes',
        operationId: 'clientsIndex',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[name]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[email]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada de clientes', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function clientsIndex(): void {}

    #[OA\Post(
        path: '/api/clients',
        summary: 'Crear cliente',
        operationId: 'clientsStore',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreClientRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Cliente creado', content: new OA\JsonContent(ref: '#/components/schemas/Client')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function clientsStore(): void {}

    #[OA\Get(
        path: '/api/clients/{client}',
        summary: 'Mostrar cliente',
        operationId: 'clientsShow',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del cliente', content: new OA\JsonContent(ref: '#/components/schemas/Client')),
        ]
    )]
    public static function clientsShow(): void {}

    #[OA\Put(
        path: '/api/clients/{client}',
        summary: 'Actualizar cliente',
        operationId: 'clientsUpdate',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateClientRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Cliente actualizado', content: new OA\JsonContent(ref: '#/components/schemas/Client')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function clientsUpdate(): void {}

    #[OA\Delete(
        path: '/api/clients/{client}',
        summary: 'Eliminar cliente',
        operationId: 'clientsDestroy',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'client', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Cliente eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function clientsDestroy(): void {}

    #[OA\Get(
        path: '/api/clients/stats',
        summary: 'Estadísticas de clientes',
        operationId: 'clientsStats',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas de clientes', content: new OA\JsonContent(type: 'object')),
        ]
    )]
    public static function clientsStats(): void {}

    #[OA\Post(
        path: '/api/clients/bulk-delete',
        summary: 'Eliminar múltiples clientes',
        operationId: 'clientsBulkDelete',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'))], type: 'object')),
        responses: [new OA\Response(response: 200, description: 'Clientes eliminados', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse'))]
    )]
    public static function clientsBulkDelete(): void {}

    #[OA\Get(
        path: '/api/clients/export',
        summary: 'Exportar clientes',
        operationId: 'clientsExport',
        tags: ['Clientes'],
        security: [['sanctum' => []]],
        responses: [new OA\Response(response: 200, description: 'Archivo exportado')]
    )]
    public static function clientsExport(): void {}
}
