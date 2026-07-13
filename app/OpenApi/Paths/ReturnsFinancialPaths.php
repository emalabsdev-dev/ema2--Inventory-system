<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class ReturnsFinancialPaths
{
    // ===================== Supplier Returns =====================

    #[OA\Get(
        path: '/api/supplier-returns',
        summary: 'List supplier returns',
        operationId: 'supplierReturnsIndex',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[purchase_order_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of supplier returns', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function supplierReturnsIndex(): void {}

    #[OA\Post(
        path: '/api/supplier-returns',
        summary: 'Create supplier return',
        operationId: 'supplierReturnsStore',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreSupplierReturnRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Supplier return created', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Supplier return created successfully'),
                new OA\Property(property: 'supplier_return', ref: '#/components/schemas/SupplierReturn'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function supplierReturnsStore(): void {}

    #[OA\Get(
        path: '/api/supplier-returns/{supplierReturn}',
        summary: 'Show supplier return',
        operationId: 'supplierReturnsShow',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'supplierReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Supplier return details', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'supplier_return', ref: '#/components/schemas/SupplierReturn'),
            ], type: 'object')),
        ]
    )]
    public static function supplierReturnsShow(): void {}

    #[OA\Put(
        path: '/api/supplier-returns/{supplierReturn}',
        summary: 'Update supplier return',
        operationId: 'supplierReturnsUpdate',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'supplierReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSupplierReturnRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Supplier return updated', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Supplier return updated successfully'),
                new OA\Property(property: 'supplier_return', ref: '#/components/schemas/SupplierReturn'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function supplierReturnsUpdate(): void {}

    #[OA\Delete(
        path: '/api/supplier-returns/{supplierReturn}',
        summary: 'Delete supplier return',
        operationId: 'supplierReturnsDestroy',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'supplierReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Supplier return deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function supplierReturnsDestroy(): void {}

    #[OA\Post(
        path: '/api/supplier-returns/bulk-delete',
        summary: 'Bulk delete supplier returns',
        operationId: 'supplierReturnsBulkDelete',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [
            new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid')),
        ], type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Supplier returns deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function supplierReturnsBulkDelete(): void {}

    #[OA\Post(
        path: '/api/supplier-returns/{id}/restore',
        summary: 'Restore supplier return',
        operationId: 'supplierReturnsRestore',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Supplier return restored', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Supplier return restored successfully'),
                new OA\Property(property: 'supplier_return', ref: '#/components/schemas/SupplierReturn'),
            ], type: 'object')),
        ]
    )]
    public static function supplierReturnsRestore(): void {}

    #[OA\Post(
        path: '/api/supplier-returns/{id}/complete',
        summary: 'Complete supplier return',
        operationId: 'supplierReturnsComplete',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Supplier return completed', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Supplier return completed successfully'),
                new OA\Property(property: 'supplier_return', ref: '#/components/schemas/SupplierReturn'),
            ], type: 'object')),
        ]
    )]
    public static function supplierReturnsComplete(): void {}

    #[OA\Get(
        path: '/api/supplier-returns/stats',
        summary: 'Supplier returns statistics',
        operationId: 'supplierReturnsStats',
        tags: ['Devoluciones Proveedor'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Supplier returns statistics', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'total', type: 'integer'),
                new OA\Property(property: 'pending', type: 'integer'),
                new OA\Property(property: 'completed', type: 'integer'),
                new OA\Property(property: 'cancelled', type: 'integer'),
            ], type: 'object')),
        ]
    )]
    public static function supplierReturnsStats(): void {}

    // ===================== Customer Returns =====================

    #[OA\Get(
        path: '/api/customer-returns',
        summary: 'List customer returns',
        operationId: 'customerReturnsIndex',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[sale_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[warehouse_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of customer returns', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function customerReturnsIndex(): void {}

    #[OA\Post(
        path: '/api/customer-returns',
        summary: 'Create customer return',
        operationId: 'customerReturnsStore',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreCustomerReturnRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Customer return created', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Customer return created successfully'),
                new OA\Property(property: 'customer_return', ref: '#/components/schemas/CustomerReturn'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function customerReturnsStore(): void {}

    #[OA\Get(
        path: '/api/customer-returns/{customerReturn}',
        summary: 'Show customer return',
        operationId: 'customerReturnsShow',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'customerReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer return details', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'customer_return', ref: '#/components/schemas/CustomerReturn'),
            ], type: 'object')),
        ]
    )]
    public static function customerReturnsShow(): void {}

    #[OA\Put(
        path: '/api/customer-returns/{customerReturn}',
        summary: 'Update customer return',
        operationId: 'customerReturnsUpdate',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'customerReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateCustomerReturnRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Customer return updated', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Customer return updated successfully'),
                new OA\Property(property: 'customer_return', ref: '#/components/schemas/CustomerReturn'),
            ], type: 'object')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function customerReturnsUpdate(): void {}

    #[OA\Delete(
        path: '/api/customer-returns/{customerReturn}',
        summary: 'Delete customer return',
        operationId: 'customerReturnsDestroy',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'customerReturn', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer return deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function customerReturnsDestroy(): void {}

    #[OA\Post(
        path: '/api/customer-returns/bulk-delete',
        summary: 'Bulk delete customer returns',
        operationId: 'customerReturnsBulkDelete',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [
            new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid')),
        ], type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Customer returns deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function customerReturnsBulkDelete(): void {}

    #[OA\Post(
        path: '/api/customer-returns/{id}/restore',
        summary: 'Restore customer return',
        operationId: 'customerReturnsRestore',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer return restored', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Customer return restored successfully'),
                new OA\Property(property: 'customer_return', ref: '#/components/schemas/CustomerReturn'),
            ], type: 'object')),
        ]
    )]
    public static function customerReturnsRestore(): void {}

    #[OA\Post(
        path: '/api/customer-returns/{id}/complete',
        summary: 'Complete customer return',
        operationId: 'customerReturnsComplete',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Customer return completed', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Customer return completed successfully'),
                new OA\Property(property: 'customer_return', ref: '#/components/schemas/CustomerReturn'),
            ], type: 'object')),
        ]
    )]
    public static function customerReturnsComplete(): void {}

    #[OA\Get(
        path: '/api/customer-returns/stats',
        summary: 'Customer returns statistics',
        operationId: 'customerReturnsStats',
        tags: ['Devoluciones Cliente'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Customer returns statistics', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'total', type: 'integer'),
                new OA\Property(property: 'pending', type: 'integer'),
                new OA\Property(property: 'completed', type: 'integer'),
                new OA\Property(property: 'cancelled', type: 'integer'),
            ], type: 'object')),
        ]
    )]
    public static function customerReturnsStats(): void {}

    // ===================== Accounts Payable =====================

    #[OA\Get(
        path: '/api/accounts-payable',
        summary: 'List accounts payable',
        operationId: 'accountsPayableIndex',
        tags: ['Cuentas por Pagar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[purchase_order_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[supplier_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[date_from]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'filter[date_to]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of accounts payable', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function accountsPayableIndex(): void {}

    #[OA\Post(
        path: '/api/accounts-payable',
        summary: 'Create accounts payable',
        operationId: 'accountsPayableStore',
        tags: ['Cuentas por Pagar'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreAccountsPayableRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Accounts payable created', content: new OA\JsonContent(ref: '#/components/schemas/AccountsPayable')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function accountsPayableStore(): void {}

    #[OA\Get(
        path: '/api/accounts-payable/{accountsPayable}',
        summary: 'Show accounts payable',
        operationId: 'accountsPayableShow',
        tags: ['Cuentas por Pagar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsPayable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Accounts payable details', content: new OA\JsonContent(ref: '#/components/schemas/AccountsPayable')),
        ]
    )]
    public static function accountsPayableShow(): void {}

    #[OA\Put(
        path: '/api/accounts-payable/{accountsPayable}',
        summary: 'Update accounts payable',
        operationId: 'accountsPayableUpdate',
        tags: ['Cuentas por Pagar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsPayable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [
            new OA\Property(property: 'status', type: 'string'),
        ], type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Accounts payable updated', content: new OA\JsonContent(ref: '#/components/schemas/AccountsPayable')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function accountsPayableUpdate(): void {}

    #[OA\Delete(
        path: '/api/accounts-payable/{accountsPayable}',
        summary: 'Delete accounts payable',
        operationId: 'accountsPayableDestroy',
        tags: ['Cuentas por Pagar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsPayable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Accounts payable deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function accountsPayableDestroy(): void {}

    #[OA\Post(
        path: '/api/accounts-payable/{accountsPayable}/payments',
        summary: 'Register payment for accounts payable',
        operationId: 'accountsPayablePay',
        tags: ['Cuentas por Pagar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsPayable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreFinancialPaymentRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Payment registered', content: new OA\JsonContent(ref: '#/components/schemas/AccountsPayable')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function accountsPayablePay(): void {}

    // ===================== Accounts Receivable =====================

    #[OA\Get(
        path: '/api/accounts-receivable',
        summary: 'List accounts receivable',
        operationId: 'accountsReceivableIndex',
        tags: ['Cuentas por Cobrar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[sale_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[client_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[date_from]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'filter[date_to]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of accounts receivable', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function accountsReceivableIndex(): void {}

    #[OA\Post(
        path: '/api/accounts-receivable',
        summary: 'Create accounts receivable',
        operationId: 'accountsReceivableStore',
        tags: ['Cuentas por Cobrar'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreAccountsReceivableRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Accounts receivable created', content: new OA\JsonContent(ref: '#/components/schemas/AccountsReceivable')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function accountsReceivableStore(): void {}

    #[OA\Get(
        path: '/api/accounts-receivable/{accountsReceivable}',
        summary: 'Show accounts receivable',
        operationId: 'accountsReceivableShow',
        tags: ['Cuentas por Cobrar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsReceivable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Accounts receivable details', content: new OA\JsonContent(ref: '#/components/schemas/AccountsReceivable')),
        ]
    )]
    public static function accountsReceivableShow(): void {}

    #[OA\Put(
        path: '/api/accounts-receivable/{accountsReceivable}',
        summary: 'Update accounts receivable',
        operationId: 'accountsReceivableUpdate',
        tags: ['Cuentas por Cobrar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsReceivable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(properties: [
            new OA\Property(property: 'status', type: 'string'),
        ], type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Accounts receivable updated', content: new OA\JsonContent(ref: '#/components/schemas/AccountsReceivable')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function accountsReceivableUpdate(): void {}

    #[OA\Delete(
        path: '/api/accounts-receivable/{accountsReceivable}',
        summary: 'Delete accounts receivable',
        operationId: 'accountsReceivableDestroy',
        tags: ['Cuentas por Cobrar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsReceivable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Accounts receivable deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function accountsReceivableDestroy(): void {}

    #[OA\Post(
        path: '/api/accounts-receivable/{accountsReceivable}/payments',
        summary: 'Register collection for accounts receivable',
        operationId: 'accountsReceivableCollect',
        tags: ['Cuentas por Cobrar'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'accountsReceivable', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreFinancialPaymentRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Collection registered', content: new OA\JsonContent(ref: '#/components/schemas/AccountsReceivable')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function accountsReceivableCollect(): void {}

    // ===================== Dashboard =====================

    #[OA\Get(
        path: '/api/dashboard',
        summary: 'Executive dashboard overview',
        operationId: 'dashboardOverview',
        tags: ['Dashboard'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'date_from', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date_to', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'warehouse_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'category_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'product_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'user_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'branch', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Executive dashboard overview', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'data', ref: '#/components/schemas/DashboardOverview'),
            ], type: 'object')),
        ]
    )]
    public static function dashboardOverview(): void {}

    #[OA\Get(
        path: '/api/dashboard/stats',
        summary: 'Dashboard statistics',
        operationId: 'dashboardStats',
        tags: ['Dashboard'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'date_from', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date_to', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'warehouse_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'category_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'product_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'user_id', in: 'query', schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'branch', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Dashboard statistics', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'data', ref: '#/components/schemas/DashboardStats'),
            ], type: 'object')),
        ]
    )]
    public static function dashboardStats(): void {}

    #[OA\Get(path: '/api/dashboard/charts', summary: 'Dashboard charts', operationId: 'dashboardCharts', tags: ['Dashboard'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Dashboard charts', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/DashboardCharts')], type: 'object'))])]
    public static function dashboardCharts(): void {}

    #[OA\Get(path: '/api/dashboard/activity', summary: 'Dashboard activity timeline', operationId: 'dashboardActivity', tags: ['Dashboard'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Dashboard activity timeline', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardActivityItem'))], type: 'object'))])]
    public static function dashboardActivity(): void {}

    #[OA\Get(path: '/api/dashboard/top-products', summary: 'Dashboard top products', operationId: 'dashboardTopProducts', tags: ['Dashboard'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Dashboard top products', content: new OA\JsonContent(type: 'object'))])]
    public static function dashboardTopProducts(): void {}

    #[OA\Get(path: '/api/dashboard/top-warehouses', summary: 'Dashboard top warehouses', operationId: 'dashboardTopWarehouses', tags: ['Dashboard'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Dashboard top warehouses', content: new OA\JsonContent(type: 'object'))])]
    public static function dashboardTopWarehouses(): void {}

    #[OA\Get(path: '/api/dashboard/financial', summary: 'Dashboard financial indicators', operationId: 'dashboardFinancial', tags: ['Dashboard'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Dashboard financial indicators', content: new OA\JsonContent(type: 'object'))])]
    public static function dashboardFinancial(): void {}

    #[OA\Get(path: '/api/dashboard/inventory', summary: 'Dashboard inventory indicators', operationId: 'dashboardInventory', tags: ['Dashboard'], security: [['sanctum' => []]], responses: [new OA\Response(response: 200, description: 'Dashboard inventory indicators', content: new OA\JsonContent(type: 'object'))])]
    public static function dashboardInventory(): void {}

    // ===================== Audit Log =====================

    #[OA\Get(
        path: '/api/audit-logs',
        summary: 'List audit logs',
        operationId: 'auditLogsIndex',
        tags: ['Auditoría'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[user_id]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[event]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[module]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[action]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[date_from]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'filter[date_to]', in: 'query', schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of audit logs', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function auditLogsIndex(): void {}

    #[OA\Get(
        path: '/api/audit-logs/{auditLog}',
        summary: 'Show audit log',
        operationId: 'auditLogsShow',
        tags: ['Auditoría'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'auditLog', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Audit log details', content: new OA\JsonContent(ref: '#/components/schemas/AuditLog')),
        ]
    )]
    public static function auditLogsShow(): void {}
}
