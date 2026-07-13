<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class PatchUpdatePaths
{
    #[OA\Patch(path: '/api/users/{user}', summary: 'Actualizar usuario parcialmente', operationId: 'usersPatch', tags: ['Usuarios'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateUserRequest')), responses: [new OA\Response(response: 200, description: 'Usuario actualizado')])]
    public static function usersPatch(): void {}

    #[OA\Patch(path: '/api/roles/{role}', summary: 'Actualizar rol parcialmente', operationId: 'rolesPatch', tags: ['Roles'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateRoleRequest')), responses: [new OA\Response(response: 200, description: 'Rol actualizado')])]
    public static function rolesPatch(): void {}

    #[OA\Patch(path: '/api/categories/{category}', summary: 'Actualizar categoría parcialmente', operationId: 'categoriesPatch', tags: ['Categorías'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'category', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateCategoryRequest')), responses: [new OA\Response(response: 200, description: 'Categoría actualizada')])]
    public static function categoriesPatch(): void {}

    #[OA\Patch(path: '/api/products/{product}', summary: 'Actualizar producto parcialmente', operationId: 'productsPatch', tags: ['Productos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'product', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateProductRequest')), responses: [new OA\Response(response: 200, description: 'Producto actualizado')])]
    public static function productsPatch(): void {}

    #[OA\Patch(path: '/api/warehouses/{warehouse}', summary: 'Actualizar almacén parcialmente', operationId: 'warehousesPatch', tags: ['Almacenes'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'warehouse', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateWarehouseRequest')), responses: [new OA\Response(response: 200, description: 'Almacén actualizado')])]
    public static function warehousesPatch(): void {}

    #[OA\Patch(path: '/api/warehouse-products/{warehouseProduct}', summary: 'Actualizar stock por almacén parcialmente', operationId: 'warehouseProductsPatch', tags: ['Inventario'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'warehouseProduct', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateWarehouseProductRequest')), responses: [new OA\Response(response: 200, description: 'Stock actualizado')])]
    public static function warehouseProductsPatch(): void {}

    #[OA\Patch(path: '/api/clients/{client}', summary: 'Actualizar cliente parcialmente', operationId: 'clientsPatch', tags: ['Clientes'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'client', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateClientRequest')), responses: [new OA\Response(response: 200, description: 'Cliente actualizado')])]
    public static function clientsPatch(): void {}

    #[OA\Patch(path: '/api/suppliers/{supplier}', summary: 'Actualizar proveedor parcialmente', operationId: 'suppliersPatch', tags: ['Proveedores'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'supplier', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSupplierRequest')), responses: [new OA\Response(response: 200, description: 'Proveedor actualizado')])]
    public static function suppliersPatch(): void {}

    #[OA\Patch(path: '/api/purchases/{purchaseOrder}', summary: 'Actualizar compra parcialmente', operationId: 'purchasesPatch', tags: ['Órdenes de Compra'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'purchaseOrder', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdatePurchaseOrderRequest')), responses: [new OA\Response(response: 200, description: 'Compra actualizada')])]
    public static function purchasesPatch(): void {}

    #[OA\Patch(path: '/api/sales/{sale}', summary: 'Actualizar venta parcialmente', operationId: 'salesPatch', tags: ['Ventas'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'sale', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSaleRequest')), responses: [new OA\Response(response: 200, description: 'Venta actualizada')])]
    public static function salesPatch(): void {}

    #[OA\Patch(path: '/api/transfers/{transfer}', summary: 'Actualizar transferencia parcialmente', operationId: 'transfersPatch', tags: ['Transferencias'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'transfer', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateTransferOrderRequest')), responses: [new OA\Response(response: 200, description: 'Transferencia actualizada')])]
    public static function transfersPatch(): void {}

    #[OA\Patch(path: '/api/stock-counts/{stockCount}', summary: 'Actualizar conteo parcialmente', operationId: 'stockCountsPatch', tags: ['Conteos Físicos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'stockCount', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateStockCountRequest')), responses: [new OA\Response(response: 200, description: 'Conteo actualizado')])]
    public static function stockCountsPatch(): void {}

    #[OA\Patch(path: '/api/customer-returns/{customerReturn}', summary: 'Actualizar devolución de cliente parcialmente', operationId: 'customerReturnsPatch', tags: ['Devoluciones Cliente'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'customerReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateCustomerReturnRequest')), responses: [new OA\Response(response: 200, description: 'Devolución actualizada')])]
    public static function customerReturnsPatch(): void {}

    #[OA\Patch(path: '/api/supplier-returns/{supplierReturn}', summary: 'Actualizar devolución de proveedor parcialmente', operationId: 'supplierReturnsPatch', tags: ['Devoluciones Proveedor'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'supplierReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSupplierReturnRequest')), responses: [new OA\Response(response: 200, description: 'Devolución actualizada')])]
    public static function supplierReturnsPatch(): void {}

    #[OA\Patch(path: '/api/accounts-payable/{accountsPayable}', summary: 'Actualizar cuenta por pagar parcialmente', operationId: 'accountsPayablePatch', tags: ['Cuentas por Pagar'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'accountsPayable', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object')), responses: [new OA\Response(response: 200, description: 'Cuenta actualizada')])]
    public static function accountsPayablePatch(): void {}

    #[OA\Patch(path: '/api/accounts-receivable/{accountsReceivable}', summary: 'Actualizar cuenta por cobrar parcialmente', operationId: 'accountsReceivablePatch', tags: ['Cuentas por Cobrar'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'accountsReceivable', in: 'path', required: true, schema: new OA\Schema(type: 'string'))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object')), responses: [new OA\Response(response: 200, description: 'Cuenta actualizada')])]
    public static function accountsReceivablePatch(): void {}
}
