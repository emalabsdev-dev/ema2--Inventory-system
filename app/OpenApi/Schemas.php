<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

// ───────────────────────────────────────
// Response Schemas
// ───────────────────────────────────────

#[OA\Schema(
    schema: 'Product',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'sku', type: 'string', description: 'SKU único del producto'),
        new OA\Property(property: 'barcode', type: 'string', nullable: true, description: 'Código de barras'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción del producto'),
        new OA\Property(property: 'image_path', type: 'string', nullable: true, description: 'Ruta de la imagen'),
        new OA\Property(property: 'brand', type: 'string', nullable: true, description: 'Marca'),
        new OA\Property(property: 'category_id', type: 'string', format: 'uuid', nullable: true, description: 'ID de la categoría'),
        new OA\Property(property: 'category', ref: '#/components/schemas/Category', description: 'Categoría del producto'),
        new OA\Property(property: 'unit', type: 'string', nullable: true, description: 'Unidad de medida'),
        new OA\Property(property: 'cost', type: 'number', format: 'float', description: 'Costo'),
        new OA\Property(property: 'price', type: 'number', format: 'float', description: 'Precio de venta'),
        new OA\Property(property: 'tax_rate', type: 'number', format: 'float', description: 'Tasa de impuesto'),
        new OA\Property(property: 'stock_min', type: 'integer', description: 'Stock mínimo'),
        new OA\Property(property: 'stock_max', type: 'integer', description: 'Stock máximo'),
        new OA\Property(property: 'current_stock', type: 'integer', description: 'Stock actual'),
        new OA\Property(property: 'stock_reserved', type: 'integer', description: 'Stock reservado'),
        new OA\Property(property: 'stock_committed', type: 'integer', description: 'Stock comprometido'),
        new OA\Property(property: 'stock_available', type: 'integer', readOnly: true, description: 'Stock disponible'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado del producto'),
        new OA\Property(property: 'variants', type: 'array', items: new OA\Items(type: 'object'), description: 'Variantes del producto'),
        new OA\Property(property: 'history', type: 'array', items: new OA\Items(type: 'object'), description: 'Historial'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class ProductDummy {}

#[OA\Schema(
    schema: 'Category',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre de la categoría'),
        new OA\Property(property: 'slug', type: 'string', nullable: true, description: 'Slug'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'icon', type: 'string', nullable: true, description: 'Icono'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'responsible', type: 'string', nullable: true, description: 'Responsable'),
        new OA\Property(property: 'products_count', type: 'integer', nullable: true, readOnly: true, description: 'Cantidad de productos'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class CategoryDummy {}

#[OA\Schema(
    schema: 'Client',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre'),
        new OA\Property(property: 'last_name', type: 'string', nullable: true, description: 'Apellido'),
        new OA\Property(property: 'full_name', type: 'string', readOnly: true, description: 'Nombre completo'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'document_type', type: 'string', nullable: true, description: 'Tipo de documento'),
        new OA\Property(property: 'document_number', type: 'string', nullable: true, description: 'Número de documento'),
        new OA\Property(property: 'company', type: 'string', nullable: true, description: 'Empresa'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'state', type: 'string', nullable: true, description: 'Estado/Provincia'),
        new OA\Property(property: 'postal_code', type: 'string', nullable: true, description: 'Código postal'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'last_purchase_date', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Última compra'),
        new OA\Property(property: 'total_spent', type: 'number', format: 'float', nullable: true, readOnly: true, description: 'Total gastado'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class ClientDummy {}

#[OA\Schema(
    schema: 'Supplier',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'company_name', type: 'string', description: 'Nombre de la empresa'),
        new OA\Property(property: 'contact_name', type: 'string', description: 'Nombre del contacto'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'tax_id', type: 'string', nullable: true, description: 'RUC/NIT'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'website', type: 'string', nullable: true, description: 'Sitio web'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'total_orders', type: 'integer', readOnly: true, description: 'Total de órdenes'),
        new OA\Property(property: 'total_spent', type: 'number', format: 'float', readOnly: true, description: 'Total gastado'),
        new OA\Property(property: 'last_order_date', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Última orden'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class SupplierDummy {}

#[OA\Schema(
    schema: 'Warehouse',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del almacén'),
        new OA\Property(property: 'code', type: 'string', description: 'Código del almacén'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'state', type: 'string', nullable: true, description: 'Estado/Provincia'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'email', type: 'string', nullable: true, description: 'Correo electrónico'),
        new OA\Property(property: 'manager', type: 'string', nullable: true, description: 'Encargado'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'is_main', type: 'boolean', description: 'Almacén principal'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class WarehouseDummy {}

#[OA\Schema(
    schema: 'WarehouseProduct',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', description: 'Producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reserved_quantity', type: 'integer', description: 'Cantidad reservada'),
        new OA\Property(property: 'available_quantity', type: 'integer', description: 'Cantidad disponible'),
        new OA\Property(property: 'minimum_stock', type: 'integer', description: 'Stock mínimo'),
        new OA\Property(property: 'maximum_stock', type: 'integer', description: 'Stock máximo'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class WarehouseProductDummy {}

#[OA\Schema(
    schema: 'InventoryMovement',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'warehouse_product_id', type: 'string', format: 'uuid', description: 'ID del inventario en almacén'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', description: 'Producto'),
        new OA\Property(property: 'warehouse_product', ref: '#/components/schemas/WarehouseProduct', description: 'Inventario en almacén'),
        new OA\Property(property: 'movement_type', type: 'string', description: 'Tipo de movimiento'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'stock_before', type: 'integer', description: 'Stock antes del movimiento'),
        new OA\Property(property: 'stock_after', type: 'integer', description: 'Stock después del movimiento'),
        new OA\Property(property: 'reference_type', type: 'string', nullable: true, description: 'Tipo de referencia'),
        new OA\Property(property: 'reference_id', type: 'string', format: 'uuid', nullable: true, description: 'ID de referencia'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del usuario creador'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario creador'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
    ],
)]
class InventoryMovementDummy {}

#[OA\Schema(
    schema: 'PurchaseOrder',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'order_number', type: 'string', readOnly: true, description: 'Número de orden'),
        new OA\Property(property: 'supplier_id', type: 'string', format: 'uuid', description: 'ID del proveedor'),
        new OA\Property(property: 'supplier', ref: '#/components/schemas/Supplier', description: 'Proveedor'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', nullable: true, description: 'Almacén'),
        new OA\Property(property: 'order_date', type: 'string', format: 'date', description: 'Fecha de orden'),
        new OA\Property(property: 'expected_date', type: 'string', format: 'date', nullable: true, description: 'Fecha esperada'),
        new OA\Property(property: 'currency', type: 'string', nullable: true, description: 'Moneda'),
        new OA\Property(property: 'payment_method', type: 'string', nullable: true, description: 'Método de pago'),
        new OA\Property(property: 'payment_status', type: 'string', description: 'Estado del pago'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'received_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de recepción'),
        new OA\Property(property: 'inventory_processed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de procesamiento de inventario'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/PurchaseOrderItem'), description: 'Items de la orden'),
        new OA\Property(property: 'total_ordered_quantity', type: 'integer', readOnly: true, description: 'Cantidad total ordenada'),
        new OA\Property(property: 'total_received_quantity', type: 'integer', readOnly: true, description: 'Cantidad total recibida'),
        new OA\Property(property: 'total_pending_quantity', type: 'integer', readOnly: true, description: 'Cantidad total pendiente'),
        new OA\Property(property: 'received_percentage', type: 'number', format: 'float', readOnly: true, description: 'Porcentaje recibido'),
        new OA\Property(property: 'subtotal', type: 'number', format: 'float', description: 'Subtotal'),
        new OA\Property(property: 'tax_percentage', type: 'number', format: 'float', description: 'Porcentaje de impuesto'),
        new OA\Property(property: 'tax_amount', type: 'number', format: 'float', description: 'Monto de impuesto'),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', description: 'Porcentaje de descuento'),
        new OA\Property(property: 'discount_amount', type: 'number', format: 'float', description: 'Monto de descuento'),
        new OA\Property(property: 'shipping_cost', type: 'number', format: 'float', description: 'Costo de envío'),
        new OA\Property(property: 'total_amount', type: 'number', format: 'float', description: 'Monto total'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class PurchaseOrderDummy {}

#[OA\Schema(
    schema: 'PurchaseOrderItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'purchase_order_id', type: 'string', format: 'uuid', description: 'ID de la orden de compra'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', nullable: true, description: 'Producto'),
        new OA\Property(property: 'product_name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'sku', type: 'string', nullable: true, description: 'SKU'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'received_quantity', type: 'integer', description: 'Cantidad recibida'),
        new OA\Property(property: 'pending_quantity', type: 'integer', description: 'Cantidad pendiente'),
        new OA\Property(property: 'received_percentage', type: 'number', format: 'float', readOnly: true, description: 'Porcentaje recibido'),
        new OA\Property(property: 'unit_cost', type: 'number', format: 'float', description: 'Costo unitario'),
        new OA\Property(property: 'subtotal', type: 'number', format: 'float', description: 'Subtotal'),
    ],
)]
class PurchaseOrderItemDummy {}

#[OA\Schema(
    schema: 'Sale',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'invoice_number', type: 'string', readOnly: true, description: 'Número de factura'),
        new OA\Property(property: 'client_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del cliente'),
        new OA\Property(property: 'client', ref: '#/components/schemas/Client', nullable: true, description: 'Cliente'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', nullable: true, description: 'Almacén'),
        new OA\Property(property: 'sale_date', type: 'string', format: 'date', description: 'Fecha de venta'),
        new OA\Property(property: 'due_date', type: 'string', format: 'date', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'currency', type: 'string', nullable: true, description: 'Moneda'),
        new OA\Property(property: 'payment_method', type: 'string', nullable: true, description: 'Método de pago'),
        new OA\Property(property: 'payment_status', type: 'string', description: 'Estado del pago'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'reservation_status', type: 'string', readOnly: true, description: 'Estado de reserva'),
        new OA\Property(property: 'delivered_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de entrega'),
        new OA\Property(property: 'inventory_processed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de procesamiento de inventario'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/SaleItem'), description: 'Items de la venta'),
        new OA\Property(property: 'subtotal', type: 'number', format: 'float', description: 'Subtotal'),
        new OA\Property(property: 'tax_percentage', type: 'number', format: 'float', description: 'Porcentaje de impuesto'),
        new OA\Property(property: 'tax_amount', type: 'number', format: 'float', description: 'Monto de impuesto'),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', description: 'Porcentaje de descuento'),
        new OA\Property(property: 'discount_amount', type: 'number', format: 'float', description: 'Monto de descuento'),
        new OA\Property(property: 'total_amount', type: 'number', format: 'float', description: 'Monto total'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class SaleDummy {}

#[OA\Schema(
    schema: 'SaleItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'sale_id', type: 'string', format: 'uuid', description: 'ID de la venta'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', nullable: true, description: 'Producto'),
        new OA\Property(property: 'product_name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'sku', type: 'string', nullable: true, description: 'SKU'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'unit_price', type: 'number', format: 'float', description: 'Precio unitario'),
        new OA\Property(property: 'subtotal', type: 'number', format: 'float', description: 'Subtotal'),
    ],
)]
class SaleItemDummy {}

#[OA\Schema(
    schema: 'TransferOrder',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'transfer_number', type: 'string', readOnly: true, description: 'Número de transferencia'),
        new OA\Property(property: 'origin_warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén origen'),
        new OA\Property(property: 'origin_warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén origen'),
        new OA\Property(property: 'destination_warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén destino'),
        new OA\Property(property: 'destination_warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén destino'),
        new OA\Property(property: 'requested_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del solicitante'),
        new OA\Property(property: 'requested_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario solicitante'),
        new OA\Property(property: 'approved_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del aprobador'),
        new OA\Property(property: 'approved_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario aprobador'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'transferred_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de transferencia'),
        new OA\Property(property: 'received_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de recepción'),
        new OA\Property(property: 'inventory_processed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de procesamiento de inventario'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/TransferOrderItem'), description: 'Items de la transferencia'),
        new OA\Property(property: 'items_count', type: 'integer', readOnly: true, description: 'Cantidad de items'),
        new OA\Property(property: 'total_quantity', type: 'integer', readOnly: true, description: 'Cantidad total'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class TransferOrderDummy {}

#[OA\Schema(
    schema: 'TransferOrderItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'transfer_order_id', type: 'string', format: 'uuid', description: 'ID de la orden de transferencia'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', description: 'Producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class TransferOrderItemDummy {}

#[OA\Schema(
    schema: 'StockCount',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'number', type: 'string', readOnly: true, description: 'Número de conteo'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del creador'),
        new OA\Property(property: 'created_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario creador'),
        new OA\Property(property: 'approved_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del aprobador'),
        new OA\Property(property: 'approved_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario aprobador'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'started_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de inicio'),
        new OA\Property(property: 'completed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de finalización'),
        new OA\Property(property: 'adjusted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de ajuste'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/StockCountItem'), description: 'Items del conteo'),
        new OA\Property(property: 'items_count', type: 'integer', readOnly: true, description: 'Cantidad de items'),
        new OA\Property(property: 'total_expected', type: 'integer', readOnly: true, description: 'Total esperado'),
        new OA\Property(property: 'total_counted', type: 'integer', readOnly: true, description: 'Total contado'),
        new OA\Property(property: 'total_difference', type: 'integer', readOnly: true, description: 'Diferencia total'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class StockCountDummy {}

#[OA\Schema(
    schema: 'StockCountItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'stock_count_id', type: 'string', format: 'uuid', description: 'ID del conteo'),
        new OA\Property(property: 'warehouse_product_id', type: 'string', format: 'uuid', description: 'ID del inventario en almacén'),
        new OA\Property(property: 'warehouse_product', ref: '#/components/schemas/WarehouseProduct', description: 'Inventario en almacén'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', description: 'Producto'),
        new OA\Property(property: 'expected_quantity', type: 'integer', description: 'Cantidad esperada'),
        new OA\Property(property: 'counted_quantity', type: 'integer', description: 'Cantidad contada'),
        new OA\Property(property: 'difference', type: 'integer', description: 'Diferencia'),
        new OA\Property(property: 'adjustment_processed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de procesamiento de ajuste'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class StockCountItemDummy {}

#[OA\Schema(
    schema: 'SupplierReturn',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'number', type: 'string', readOnly: true, description: 'Número de devolución'),
        new OA\Property(property: 'purchase_order_id', type: 'string', format: 'uuid', description: 'ID de la orden de compra'),
        new OA\Property(property: 'purchase_order', ref: '#/components/schemas/PurchaseOrder', description: 'Orden de compra'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del creador'),
        new OA\Property(property: 'created_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario creador'),
        new OA\Property(property: 'approved_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del aprobador'),
        new OA\Property(property: 'approved_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario aprobador'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'completed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de finalización'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/SupplierReturnItem'), description: 'Items de la devolución'),
        new OA\Property(property: 'total_quantity', type: 'integer', readOnly: true, description: 'Cantidad total'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class SupplierReturnDummy {}

#[OA\Schema(
    schema: 'SupplierReturnItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'supplier_return_id', type: 'string', format: 'uuid', description: 'ID de la devolución'),
        new OA\Property(property: 'purchase_order_item_id', type: 'string', format: 'uuid', description: 'ID del item de compra'),
        new OA\Property(property: 'purchase_order_item', ref: '#/components/schemas/PurchaseOrderItem', description: 'Item de orden de compra'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', description: 'Producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class SupplierReturnItemDummy {}

#[OA\Schema(
    schema: 'CustomerReturn',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'number', type: 'string', readOnly: true, description: 'Número de devolución'),
        new OA\Property(property: 'sale_id', type: 'string', format: 'uuid', description: 'ID de la venta'),
        new OA\Property(property: 'sale', ref: '#/components/schemas/Sale', description: 'Venta'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'warehouse', ref: '#/components/schemas/Warehouse', description: 'Almacén'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del creador'),
        new OA\Property(property: 'created_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario creador'),
        new OA\Property(property: 'approved_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del aprobador'),
        new OA\Property(property: 'approved_user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario aprobador'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'completed_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de finalización'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/CustomerReturnItem'), description: 'Items de la devolución'),
        new OA\Property(property: 'total_quantity', type: 'integer', readOnly: true, description: 'Cantidad total'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class CustomerReturnDummy {}

#[OA\Schema(
    schema: 'CustomerReturnItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'customer_return_id', type: 'string', format: 'uuid', description: 'ID de la devolución'),
        new OA\Property(property: 'sale_item_id', type: 'string', format: 'uuid', description: 'ID del item de venta'),
        new OA\Property(property: 'sale_item', ref: '#/components/schemas/SaleItem', nullable: true, description: 'Item de venta'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'product', ref: '#/components/schemas/Product', description: 'Producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class CustomerReturnItemDummy {}

#[OA\Schema(
    schema: 'User',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'avatar', type: 'string', nullable: true, description: 'URL del avatar'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Verificación de correo'),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(ref: '#/components/schemas/Role'), description: 'Roles del usuario'),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'string'), description: 'Permisos del usuario'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class UserDummy {}

#[OA\Schema(
    schema: 'Role',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del rol'),
        new OA\Property(property: 'guard_name', type: 'string', description: 'Guard'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'is_system', type: 'boolean', description: 'Es rol del sistema'),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(ref: '#/components/schemas/Permission'), description: 'Permisos del rol'),
        new OA\Property(property: 'users_count', type: 'integer', nullable: true, readOnly: true, description: 'Cantidad de usuarios'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
    ],
)]
class RoleDummy {}

#[OA\Schema(
    schema: 'Permission',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del permiso'),
        new OA\Property(property: 'guard_name', type: 'string', description: 'Guard'),
    ],
)]
class PermissionDummy {}

#[OA\Schema(
    schema: 'AccountsPayable',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'purchase_order_id', type: 'string', format: 'uuid', description: 'ID de la orden de compra'),
        new OA\Property(property: 'purchase_order', ref: '#/components/schemas/PurchaseOrder', nullable: true, description: 'Orden de compra'),
        new OA\Property(property: 'supplier_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del proveedor'),
        new OA\Property(property: 'supplier', ref: '#/components/schemas/Supplier', nullable: true, description: 'Proveedor'),
        new OA\Property(property: 'total_amount', type: 'number', format: 'float', description: 'Monto total'),
        new OA\Property(property: 'paid_amount', type: 'number', format: 'float', description: 'Monto pagado'),
        new OA\Property(property: 'pending_amount', type: 'number', format: 'float', readOnly: true, description: 'Monto pendiente'),
        new OA\Property(property: 'issued_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de emisión'),
        new OA\Property(property: 'due_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'payments', type: 'array', items: new OA\Items(ref: '#/components/schemas/AccountsPayablePayment'), description: 'Pagos'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class AccountsPayableDummy {}

#[OA\Schema(
    schema: 'AccountsReceivable',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'sale_id', type: 'string', format: 'uuid', description: 'ID de la venta'),
        new OA\Property(property: 'sale', ref: '#/components/schemas/Sale', nullable: true, description: 'Venta'),
        new OA\Property(property: 'client_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del cliente'),
        new OA\Property(property: 'client', ref: '#/components/schemas/Client', nullable: true, description: 'Cliente'),
        new OA\Property(property: 'total_amount', type: 'number', format: 'float', description: 'Monto total'),
        new OA\Property(property: 'paid_amount', type: 'number', format: 'float', description: 'Monto pagado'),
        new OA\Property(property: 'pending_amount', type: 'number', format: 'float', readOnly: true, description: 'Monto pendiente'),
        new OA\Property(property: 'issued_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de emisión'),
        new OA\Property(property: 'due_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'payments', type: 'array', items: new OA\Items(ref: '#/components/schemas/AccountsReceivablePayment'), description: 'Pagos'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class AccountsReceivableDummy {}

#[OA\Schema(
    schema: 'AccountsPayablePayment',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'amount', type: 'number', format: 'float', description: 'Monto'),
        new OA\Property(property: 'paid_at', type: 'string', format: 'date-time', description: 'Fecha de pago'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del usuario creador'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario creador'),
        new OA\Property(property: 'payment_method', type: 'string', description: 'Método de pago'),
        new OA\Property(property: 'reference', type: 'string', nullable: true, description: 'Referencia'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
    ],
)]
class AccountsPayablePaymentDummy {}

#[OA\Schema(
    schema: 'AccountsReceivablePayment',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'amount', type: 'number', format: 'float', description: 'Monto'),
        new OA\Property(property: 'paid_at', type: 'string', format: 'date-time', description: 'Fecha de pago'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true, description: 'ID del usuario creador'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario creador'),
        new OA\Property(property: 'payment_method', type: 'string', description: 'Método de pago'),
        new OA\Property(property: 'reference', type: 'string', nullable: true, description: 'Referencia'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
    ],
)]
class AccountsReceivablePaymentDummy {}

#[OA\Schema(
    schema: 'AuditLog',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del usuario'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario'),
        new OA\Property(property: 'event', type: 'string', description: 'Evento'),
        new OA\Property(property: 'module', type: 'string', nullable: true, description: 'Módulo'),
        new OA\Property(property: 'model_type', type: 'string', description: 'Tipo de modelo'),
        new OA\Property(property: 'model_id', type: 'string', description: 'ID del modelo'),
        new OA\Property(property: 'action', type: 'string', description: 'Acción'),
        new OA\Property(property: 'old_values', type: 'object', nullable: true, description: 'Valores anteriores'),
        new OA\Property(property: 'new_values', type: 'object', nullable: true, description: 'Valores nuevos'),
        new OA\Property(property: 'ip_address', type: 'string', nullable: true, description: 'Dirección IP'),
        new OA\Property(property: 'user_agent', type: 'string', nullable: true, description: 'User agent'),
        new OA\Property(property: 'url', type: 'string', nullable: true, description: 'URL'),
        new OA\Property(property: 'method', type: 'string', nullable: true, description: 'Método HTTP'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
    ],
)]
class AuditLogDummy {}

#[OA\Schema(
    schema: 'DashboardStats',
    type: 'object',
    properties: [
        new OA\Property(property: 'inventory', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'purchases', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'sales', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'transfers', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'stock_counts', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'returns', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'financial', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'notifications', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'audit', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
        new OA\Property(property: 'users', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'number')),
    ],
)]
class DashboardStatsDummy {}

#[OA\Schema(
    schema: 'DashboardSeriesPoint',
    type: 'object',
    properties: [
        new OA\Property(property: 'label', type: 'string'),
        new OA\Property(property: 'value', type: 'number', format: 'float'),
        new OA\Property(property: 'month', type: 'string', nullable: true),
        new OA\Property(property: 'date', type: 'string', nullable: true),
    ],
)]
class DashboardSeriesPointDummy {}

#[OA\Schema(
    schema: 'DashboardProductMetric',
    type: 'object',
    properties: [
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'sku', type: 'string', nullable: true),
        new OA\Property(property: 'quantity', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'movements', type: 'number', format: 'float', nullable: true),
    ],
)]
class DashboardProductMetricDummy {}

#[OA\Schema(
    schema: 'DashboardWarehouseMetric',
    type: 'object',
    properties: [
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'name', type: 'string'),
        new OA\Property(property: 'quantity', type: 'number', format: 'float', nullable: true),
        new OA\Property(property: 'value', type: 'number', format: 'float', nullable: true),
    ],
)]
class DashboardWarehouseMetricDummy {}

#[OA\Schema(
    schema: 'DashboardActivityItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string'),
        new OA\Property(property: 'module', type: 'string'),
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'description', type: 'string'),
        new OA\Property(property: 'status', type: 'string'),
        new OA\Property(property: 'date', type: 'string', format: 'date-time'),
        new OA\Property(property: 'url', type: 'string'),
    ],
)]
class DashboardActivityItemDummy {}

#[OA\Schema(
    schema: 'DashboardCharts',
    type: 'object',
    properties: [
        new OA\Property(property: 'sales_last_12_months', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'purchases_last_12_months', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'inventory_movements', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'products_most_movement', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardProductMetric')),
        new OA\Property(property: 'products_least_movement', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardProductMetric')),
        new OA\Property(property: 'top_products_sold', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardProductMetric')),
        new OA\Property(property: 'top_products_purchased', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardProductMetric')),
        new OA\Property(property: 'stock_by_warehouse', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardWarehouseMetric')),
        new OA\Property(property: 'value_by_warehouse', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardWarehouseMetric')),
        new OA\Property(property: 'stock_counts_by_status', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'transfers_by_status', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'sales_by_status', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'purchases_by_status', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'notifications_by_level', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
        new OA\Property(property: 'audit_activity', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardSeriesPoint')),
    ],
)]
class DashboardChartsDummy {}

#[OA\Schema(
    schema: 'DashboardOverview',
    type: 'object',
    properties: [
        new OA\Property(property: 'summary', type: 'object'),
        new OA\Property(property: 'stats', ref: '#/components/schemas/DashboardStats'),
        new OA\Property(property: 'charts', ref: '#/components/schemas/DashboardCharts'),
        new OA\Property(property: 'activity', type: 'array', items: new OA\Items(ref: '#/components/schemas/DashboardActivityItem')),
        new OA\Property(property: 'top_products', type: 'object'),
        new OA\Property(property: 'top_warehouses', type: 'object'),
        new OA\Property(property: 'financial', type: 'object'),
        new OA\Property(property: 'inventory', type: 'object'),
    ],
)]
class DashboardOverviewDummy {}

#[OA\Schema(
    schema: 'ReportCenterMeta',
    type: 'object',
    properties: [
        new OA\Property(property: 'type', type: 'string', example: 'inventory'),
        new OA\Property(property: 'title', type: 'string', example: 'Inventario'),
        new OA\Property(property: 'filters', type: 'object', example: ['date_from' => '2026-01-01', 'date_to' => '2026-12-31']),
        new OA\Property(property: 'generated_at', type: 'string', format: 'date-time'),
    ],
)]
class ReportCenterMetaDummy {}

#[OA\Schema(
    schema: 'ReportCenterChartPoint',
    type: 'object',
    properties: [
        new OA\Property(property: 'label', type: 'string', example: 'Completado'),
        new OA\Property(property: 'value', type: 'number', format: 'float', example: 1250.50),
    ],
)]
class ReportCenterChartPointDummy {}

#[OA\Schema(
    schema: 'ReportCenterReport',
    type: 'object',
    properties: [
        new OA\Property(property: 'meta', ref: '#/components/schemas/ReportCenterMeta'),
        new OA\Property(property: 'summary', type: 'object', example: ['rows' => 10, 'total' => 1200]),
        new OA\Property(property: 'columns', type: 'array', items: new OA\Items(type: 'string'), example: ['Producto', 'Stock', 'Valor']),
        new OA\Property(property: 'rows', type: 'array', items: new OA\Items(type: 'object'), example: [['Producto' => 'SKU demo', 'Stock' => 10, 'Valor' => 250.00]]),
        new OA\Property(property: 'charts', type: 'array', items: new OA\Items(ref: '#/components/schemas/ReportCenterChartPoint')),
        new OA\Property(property: 'totals', type: 'object', example: ['rows' => 10, 'numeric_total' => 2500]),
    ],
)]
class ReportCenterReportDummy {}

#[OA\Schema(
    schema: 'ReportCenterOverview',
    type: 'object',
    properties: [
        new OA\Property(property: 'meta', ref: '#/components/schemas/ReportCenterMeta'),
        new OA\Property(property: 'summary', type: 'object'),
        new OA\Property(property: 'reports', type: 'array', items: new OA\Items(type: 'object', properties: [
            new OA\Property(property: 'type', type: 'string', example: 'inventory'),
            new OA\Property(property: 'label', type: 'string', example: 'Inventario'),
        ])),
    ],
)]
class ReportCenterOverviewDummy {}

#[OA\Schema(
    schema: 'UserToken',
    type: 'object',
    properties: [
        new OA\Property(property: 'token', type: 'string', description: 'Token de autenticación'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', description: 'Datos del usuario'),
    ],
)]
class UserTokenDummy {}

#[OA\Schema(
    schema: 'PaginatedResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object'), description: 'Array de datos paginados'),
        new OA\Property(property: 'current_page', type: 'integer', description: 'Página actual'),
        new OA\Property(property: 'last_page', type: 'integer', description: 'Última página'),
        new OA\Property(property: 'per_page', type: 'integer', description: 'Elementos por página'),
        new OA\Property(property: 'total', type: 'integer', description: 'Total de elementos'),
        new OA\Property(property: 'from', type: 'integer', nullable: true, description: 'Desde'),
        new OA\Property(property: 'to', type: 'integer', nullable: true, description: 'Hasta'),
        new OA\Property(property: 'first_page_url', type: 'string', description: 'URL de la primera página'),
        new OA\Property(property: 'last_page_url', type: 'string', description: 'URL de la última página'),
        new OA\Property(property: 'next_page_url', type: 'string', nullable: true, description: 'URL de la siguiente página'),
        new OA\Property(property: 'prev_page_url', type: 'string', nullable: true, description: 'URL de la página anterior'),
        new OA\Property(property: 'path', type: 'string', description: 'Ruta base'),
    ],
)]
class PaginatedResponseDummy {}

#[OA\Schema(
    schema: 'MessageResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string', description: 'Mensaje'),
    ],
)]
class MessageResponseDummy {}

#[OA\Schema(
    schema: 'ErrorResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', type: 'string', description: 'Mensaje de error'),
        new OA\Property(property: 'errors', type: 'object', nullable: true, description: 'Errores detallados'),
    ],
)]
class ErrorResponseDummy {}

#[OA\Schema(
    schema: 'AuthResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/User', description: 'Datos del usuario'),
        new OA\Property(property: 'token', type: 'string', description: 'Token de autenticación'),
    ],
)]
class AuthResponseDummy {}

// ───────────────────────────────────────
// Request Schemas
// ───────────────────────────────────────

#[OA\Schema(
    schema: 'LoginRequest',
    type: 'object',
    required: ['email', 'password'],
    properties: [
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'password', type: 'string', description: 'Contraseña'),
    ],
)]
class LoginRequestDummy {}

#[OA\Schema(
    schema: 'StoreProductRequest',
    type: 'object',
    required: ['sku', 'name'],
    properties: [
        new OA\Property(property: 'sku', type: 'string', description: 'SKU único del producto'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'barcode', type: 'string', nullable: true, description: 'Código de barras'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'image_path', type: 'string', nullable: true, description: 'Ruta de la imagen'),
        new OA\Property(property: 'brand', type: 'string', nullable: true, description: 'Marca'),
        new OA\Property(property: 'category_id', type: 'string', format: 'uuid', nullable: true, description: 'ID de la categoría'),
        new OA\Property(property: 'unit', type: 'string', nullable: true, description: 'Unidad de medida'),
        new OA\Property(property: 'cost', type: 'number', format: 'float', description: 'Costo'),
        new OA\Property(property: 'price', type: 'number', format: 'float', description: 'Precio de venta'),
        new OA\Property(property: 'tax_rate', type: 'number', format: 'float', description: 'Tasa de impuesto'),
        new OA\Property(property: 'stock_min', type: 'integer', description: 'Stock mínimo'),
        new OA\Property(property: 'stock_max', type: 'integer', description: 'Stock máximo'),
        new OA\Property(property: 'current_stock', type: 'integer', description: 'Stock actual'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'variants', type: 'array', items: new OA\Items(type: 'object'), nullable: true, description: 'Variantes'),
    ],
)]
class StoreProductRequestDummy {}

#[OA\Schema(
    schema: 'UpdateProductRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'sku', type: 'string', description: 'SKU único del producto'),
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'barcode', type: 'string', nullable: true, description: 'Código de barras'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'image_path', type: 'string', nullable: true, description: 'Ruta de la imagen'),
        new OA\Property(property: 'brand', type: 'string', nullable: true, description: 'Marca'),
        new OA\Property(property: 'category_id', type: 'string', format: 'uuid', nullable: true, description: 'ID de la categoría'),
        new OA\Property(property: 'unit', type: 'string', nullable: true, description: 'Unidad de medida'),
        new OA\Property(property: 'cost', type: 'number', format: 'float', description: 'Costo'),
        new OA\Property(property: 'price', type: 'number', format: 'float', description: 'Precio de venta'),
        new OA\Property(property: 'tax_rate', type: 'number', format: 'float', description: 'Tasa de impuesto'),
        new OA\Property(property: 'stock_min', type: 'integer', description: 'Stock mínimo'),
        new OA\Property(property: 'stock_max', type: 'integer', description: 'Stock máximo'),
        new OA\Property(property: 'current_stock', type: 'integer', description: 'Stock actual'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'variants', type: 'array', items: new OA\Items(type: 'object'), nullable: true, description: 'Variantes'),
    ],
)]
class UpdateProductRequestDummy {}

#[OA\Schema(
    schema: 'StoreCategoryRequest',
    type: 'object',
    required: ['name', 'status'],
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre de la categoría'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'icon', type: 'string', nullable: true, description: 'Icono'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'responsible', type: 'string', nullable: true, description: 'Responsable'),
    ],
)]
class StoreCategoryRequestDummy {}

#[OA\Schema(
    schema: 'UpdateCategoryRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre de la categoría'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'icon', type: 'string', nullable: true, description: 'Icono'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'responsible', type: 'string', nullable: true, description: 'Responsable'),
    ],
)]
class UpdateCategoryRequestDummy {}

#[OA\Schema(
    schema: 'StoreClientRequest',
    type: 'object',
    required: ['name', 'email', 'status'],
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre'),
        new OA\Property(property: 'last_name', type: 'string', nullable: true, description: 'Apellido'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'document_type', type: 'string', nullable: true, description: 'Tipo de documento'),
        new OA\Property(property: 'document_number', type: 'string', nullable: true, description: 'Número de documento'),
        new OA\Property(property: 'company', type: 'string', nullable: true, description: 'Empresa'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'state', type: 'string', nullable: true, description: 'Estado/Provincia'),
        new OA\Property(property: 'postal_code', type: 'string', nullable: true, description: 'Código postal'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class StoreClientRequestDummy {}

#[OA\Schema(
    schema: 'UpdateClientRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre'),
        new OA\Property(property: 'last_name', type: 'string', nullable: true, description: 'Apellido'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'document_type', type: 'string', nullable: true, description: 'Tipo de documento'),
        new OA\Property(property: 'document_number', type: 'string', nullable: true, description: 'Número de documento'),
        new OA\Property(property: 'company', type: 'string', nullable: true, description: 'Empresa'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'state', type: 'string', nullable: true, description: 'Estado/Provincia'),
        new OA\Property(property: 'postal_code', type: 'string', nullable: true, description: 'Código postal'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class UpdateClientRequestDummy {}

#[OA\Schema(
    schema: 'StoreSupplierRequest',
    type: 'object',
    required: ['company_name', 'contact_name', 'email', 'status'],
    properties: [
        new OA\Property(property: 'company_name', type: 'string', description: 'Nombre de la empresa'),
        new OA\Property(property: 'contact_name', type: 'string', description: 'Nombre del contacto'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'tax_id', type: 'string', nullable: true, description: 'RUC/NIT'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'website', type: 'string', nullable: true, description: 'Sitio web'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class StoreSupplierRequestDummy {}

#[OA\Schema(
    schema: 'UpdateSupplierRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'company_name', type: 'string', description: 'Nombre de la empresa'),
        new OA\Property(property: 'contact_name', type: 'string', description: 'Nombre del contacto'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'tax_id', type: 'string', nullable: true, description: 'RUC/NIT'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'website', type: 'string', nullable: true, description: 'Sitio web'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class UpdateSupplierRequestDummy {}

#[OA\Schema(
    schema: 'StoreWarehouseRequest',
    type: 'object',
    required: ['name', 'code', 'status'],
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del almacén'),
        new OA\Property(property: 'code', type: 'string', description: 'Código del almacén'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'state', type: 'string', nullable: true, description: 'Estado/Provincia'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'email', type: 'string', nullable: true, description: 'Correo electrónico'),
        new OA\Property(property: 'manager', type: 'string', nullable: true, description: 'Encargado'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'is_main', type: 'boolean', description: 'Almacén principal'),
    ],
)]
class StoreWarehouseRequestDummy {}

#[OA\Schema(
    schema: 'UpdateWarehouseRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del almacén'),
        new OA\Property(property: 'code', type: 'string', description: 'Código del almacén'),
        new OA\Property(property: 'address', type: 'string', nullable: true, description: 'Dirección'),
        new OA\Property(property: 'city', type: 'string', nullable: true, description: 'Ciudad'),
        new OA\Property(property: 'state', type: 'string', nullable: true, description: 'Estado/Provincia'),
        new OA\Property(property: 'country', type: 'string', nullable: true, description: 'País'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, description: 'Teléfono'),
        new OA\Property(property: 'email', type: 'string', nullable: true, description: 'Correo electrónico'),
        new OA\Property(property: 'manager', type: 'string', nullable: true, description: 'Encargado'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'is_main', type: 'boolean', description: 'Almacén principal'),
    ],
)]
class UpdateWarehouseRequestDummy {}

#[OA\Schema(
    schema: 'StoreWarehouseProductRequest',
    type: 'object',
    required: ['warehouse_id', 'product_id', 'quantity'],
    properties: [
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reserved_quantity', type: 'integer', description: 'Cantidad reservada'),
        new OA\Property(property: 'minimum_stock', type: 'integer', description: 'Stock mínimo'),
        new OA\Property(property: 'maximum_stock', type: 'integer', description: 'Stock máximo'),
    ],
)]
class StoreWarehouseProductRequestDummy {}

#[OA\Schema(
    schema: 'UpdateWarehouseProductRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reserved_quantity', type: 'integer', description: 'Cantidad reservada'),
        new OA\Property(property: 'minimum_stock', type: 'integer', description: 'Stock mínimo'),
        new OA\Property(property: 'maximum_stock', type: 'integer', description: 'Stock máximo'),
    ],
)]
class UpdateWarehouseProductRequestDummy {}

#[OA\Schema(
    schema: 'StoreInventoryMovementRequest',
    type: 'object',
    required: ['warehouse_id', 'product_id', 'movement_type', 'quantity'],
    properties: [
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'movement_type', type: 'string', description: 'Tipo de movimiento'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reference_type', type: 'string', nullable: true, description: 'Tipo de referencia'),
        new OA\Property(property: 'reference_id', type: 'string', format: 'uuid', nullable: true, description: 'ID de referencia'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class StoreInventoryMovementRequestDummy {}

#[OA\Schema(
    schema: 'StorePurchaseOrderRequest',
    type: 'object',
    required: ['supplier_id', 'order_date', 'items'],
    properties: [
        new OA\Property(property: 'supplier_id', type: 'string', format: 'uuid', description: 'ID del proveedor'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del almacén'),
        new OA\Property(property: 'order_date', type: 'string', format: 'date', description: 'Fecha de orden'),
        new OA\Property(property: 'expected_date', type: 'string', format: 'date', nullable: true, description: 'Fecha esperada'),
        new OA\Property(property: 'currency', type: 'string', nullable: true, description: 'Moneda'),
        new OA\Property(property: 'payment_method', type: 'string', nullable: true, description: 'Método de pago'),
        new OA\Property(property: 'payment_status', type: 'string', description: 'Estado del pago'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'tax_percentage', type: 'number', format: 'float', description: 'Porcentaje de impuesto'),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', description: 'Porcentaje de descuento'),
        new OA\Property(property: 'shipping_cost', type: 'number', format: 'float', description: 'Costo de envío'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/PurchaseOrderItemRequest'), description: 'Items de la orden'),
    ],
)]
class StorePurchaseOrderRequestDummy {}

#[OA\Schema(
    schema: 'UpdatePurchaseOrderRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del almacén'),
        new OA\Property(property: 'expected_date', type: 'string', format: 'date', nullable: true, description: 'Fecha esperada'),
        new OA\Property(property: 'currency', type: 'string', nullable: true, description: 'Moneda'),
        new OA\Property(property: 'payment_method', type: 'string', nullable: true, description: 'Método de pago'),
        new OA\Property(property: 'payment_status', type: 'string', description: 'Estado del pago'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'tax_percentage', type: 'number', format: 'float', description: 'Porcentaje de impuesto'),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', description: 'Porcentaje de descuento'),
        new OA\Property(property: 'shipping_cost', type: 'number', format: 'float', description: 'Costo de envío'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/PurchaseOrderItemRequest'), description: 'Items de la orden'),
    ],
)]
class UpdatePurchaseOrderRequestDummy {}

#[OA\Schema(
    schema: 'PurchaseOrderItemRequest',
    type: 'object',
    required: ['product_name', 'quantity', 'unit_cost'],
    properties: [
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del producto'),
        new OA\Property(property: 'product_name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'sku', type: 'string', nullable: true, description: 'SKU'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'unit_cost', type: 'number', format: 'float', description: 'Costo unitario'),
    ],
)]
class PurchaseOrderItemRequestDummy {}

#[OA\Schema(
    schema: 'StoreSaleRequest',
    type: 'object',
    required: ['sale_date', 'items'],
    properties: [
        new OA\Property(property: 'client_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del cliente'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del almacén'),
        new OA\Property(property: 'sale_date', type: 'string', format: 'date', description: 'Fecha de venta'),
        new OA\Property(property: 'due_date', type: 'string', format: 'date', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'currency', type: 'string', nullable: true, description: 'Moneda'),
        new OA\Property(property: 'payment_method', type: 'string', nullable: true, description: 'Método de pago'),
        new OA\Property(property: 'payment_status', type: 'string', description: 'Estado del pago'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'tax_percentage', type: 'number', format: 'float', description: 'Porcentaje de impuesto'),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', description: 'Porcentaje de descuento'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/SaleItemRequest'), description: 'Items de la venta'),
    ],
)]
class StoreSaleRequestDummy {}

#[OA\Schema(
    schema: 'UpdateSaleRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'client_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del cliente'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del almacén'),
        new OA\Property(property: 'sale_date', type: 'string', format: 'date', description: 'Fecha de venta'),
        new OA\Property(property: 'due_date', type: 'string', format: 'date', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'currency', type: 'string', nullable: true, description: 'Moneda'),
        new OA\Property(property: 'payment_method', type: 'string', nullable: true, description: 'Método de pago'),
        new OA\Property(property: 'payment_status', type: 'string', description: 'Estado del pago'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'tax_percentage', type: 'number', format: 'float', description: 'Porcentaje de impuesto'),
        new OA\Property(property: 'discount_percentage', type: 'number', format: 'float', description: 'Porcentaje de descuento'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/SaleItemRequest'), description: 'Items de la venta'),
    ],
)]
class UpdateSaleRequestDummy {}

#[OA\Schema(
    schema: 'SaleItemRequest',
    type: 'object',
    required: ['product_name', 'quantity', 'unit_price'],
    properties: [
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del producto'),
        new OA\Property(property: 'product_name', type: 'string', description: 'Nombre del producto'),
        new OA\Property(property: 'sku', type: 'string', nullable: true, description: 'SKU'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'unit_price', type: 'number', format: 'float', description: 'Precio unitario'),
    ],
)]
class SaleItemRequestDummy {}

#[OA\Schema(
    schema: 'StoreTransferOrderRequest',
    type: 'object',
    required: ['origin_warehouse_id', 'destination_warehouse_id', 'items'],
    properties: [
        new OA\Property(property: 'origin_warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén origen'),
        new OA\Property(property: 'destination_warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén destino'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/TransferOrderItemRequest'), description: 'Items de la transferencia'),
    ],
)]
class StoreTransferOrderRequestDummy {}

#[OA\Schema(
    schema: 'UpdateTransferOrderRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class UpdateTransferOrderRequestDummy {}

#[OA\Schema(
    schema: 'TransferOrderItemRequest',
    type: 'object',
    required: ['product_id', 'quantity'],
    properties: [
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
    ],
)]
class TransferOrderItemRequestDummy {}

#[OA\Schema(
    schema: 'StoreStockCountRequest',
    type: 'object',
    required: ['warehouse_id', 'items'],
    properties: [
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/StockCountItemRequest'), description: 'Items del conteo'),
    ],
)]
class StoreStockCountRequestDummy {}

#[OA\Schema(
    schema: 'UpdateStockCountRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class UpdateStockCountRequestDummy {}

#[OA\Schema(
    schema: 'StockCountItemRequest',
    type: 'object',
    required: ['warehouse_product_id', 'product_id', 'counted_quantity'],
    properties: [
        new OA\Property(property: 'warehouse_product_id', type: 'string', format: 'uuid', description: 'ID del inventario en almacén'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'counted_quantity', type: 'integer', description: 'Cantidad contada'),
    ],
)]
class StockCountItemRequestDummy {}

#[OA\Schema(
    schema: 'StoreSupplierReturnRequest',
    type: 'object',
    required: ['purchase_order_id', 'warehouse_id', 'items'],
    properties: [
        new OA\Property(property: 'purchase_order_id', type: 'string', format: 'uuid', description: 'ID de la orden de compra'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/SupplierReturnItemRequest'), description: 'Items de la devolución'),
    ],
)]
class StoreSupplierReturnRequestDummy {}

#[OA\Schema(
    schema: 'UpdateSupplierReturnRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class UpdateSupplierReturnRequestDummy {}

#[OA\Schema(
    schema: 'SupplierReturnItemRequest',
    type: 'object',
    required: ['purchase_order_item_id', 'product_id', 'quantity'],
    properties: [
        new OA\Property(property: 'purchase_order_item_id', type: 'string', format: 'uuid', description: 'ID del item de compra'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
    ],
)]
class SupplierReturnItemRequestDummy {}

#[OA\Schema(
    schema: 'StoreCustomerReturnRequest',
    type: 'object',
    required: ['sale_id', 'warehouse_id', 'items'],
    properties: [
        new OA\Property(property: 'sale_id', type: 'string', format: 'uuid', description: 'ID de la venta'),
        new OA\Property(property: 'warehouse_id', type: 'string', format: 'uuid', description: 'ID del almacén'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
        new OA\Property(property: 'items', type: 'array', items: new OA\Items(ref: '#/components/schemas/CustomerReturnItemRequest'), description: 'Items de la devolución'),
    ],
)]
class StoreCustomerReturnRequestDummy {}

#[OA\Schema(
    schema: 'UpdateCustomerReturnRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class UpdateCustomerReturnRequestDummy {}

#[OA\Schema(
    schema: 'CustomerReturnItemRequest',
    type: 'object',
    required: ['sale_item_id', 'product_id', 'quantity'],
    properties: [
        new OA\Property(property: 'sale_item_id', type: 'string', format: 'uuid', description: 'ID del item de venta'),
        new OA\Property(property: 'product_id', type: 'string', format: 'uuid', description: 'ID del producto'),
        new OA\Property(property: 'quantity', type: 'integer', description: 'Cantidad'),
        new OA\Property(property: 'reason', type: 'string', nullable: true, description: 'Motivo'),
    ],
)]
class CustomerReturnItemRequestDummy {}

#[OA\Schema(
    schema: 'StoreUserRequest',
    type: 'object',
    required: ['name', 'email', 'password', 'status'],
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'password', type: 'string', description: 'Contraseña'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'integer'), description: 'IDs de roles'),
    ],
)]
class StoreUserRequestDummy {}

#[OA\Schema(
    schema: 'UpdateUserRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre'),
        new OA\Property(property: 'email', type: 'string', description: 'Correo electrónico'),
        new OA\Property(property: 'password', type: 'string', description: 'Contraseña'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
        new OA\Property(property: 'roles', type: 'array', items: new OA\Items(type: 'integer'), description: 'IDs de roles'),
    ],
)]
class UpdateUserRequestDummy {}

#[OA\Schema(
    schema: 'Notification',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true, description: 'Identificador único'),
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid', nullable: true, description: 'ID del usuario'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', nullable: true, description: 'Usuario'),
        new OA\Property(property: 'type', type: 'string', description: 'Tipo de notificación'),
        new OA\Property(property: 'category', type: 'string', description: 'Categoría'),
        new OA\Property(property: 'level', type: 'string', description: 'Nivel (success/info/warning/danger)'),
        new OA\Property(property: 'title', type: 'string', description: 'Título'),
        new OA\Property(property: 'message', type: 'string', nullable: true, description: 'Mensaje'),
        new OA\Property(property: 'data', type: 'object', nullable: true, description: 'Datos adicionales'),
        new OA\Property(property: 'icon', type: 'string', nullable: true, description: 'Icono'),
        new OA\Property(property: 'action_url', type: 'string', nullable: true, description: 'URL de acción'),
        new OA\Property(property: 'is_read', type: 'boolean', description: 'Leída'),
        new OA\Property(property: 'read_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de lectura'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de creación'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true, description: 'Fecha de actualización'),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true, description: 'Fecha de eliminación'),
    ],
)]
class NotificationDummy {}

#[OA\Schema(
    schema: 'StoreNotificationRequest',
    type: 'object',
    required: ['type', 'category', 'level', 'title'],
    properties: [
        new OA\Property(property: 'user_id', type: 'string', format: 'uuid', nullable: true, description: 'Usuario destinatario. Si se omite, se usa el usuario autenticado.'),
        new OA\Property(property: 'type', type: 'string', example: 'system.notification'),
        new OA\Property(property: 'category', type: 'string', enum: ['purchase', 'sale', 'inventory', 'warehouse', 'transfer', 'stock_count', 'return', 'payable', 'receivable', 'audit', 'system'], example: 'system'),
        new OA\Property(property: 'level', type: 'string', enum: ['success', 'info', 'warning', 'danger'], example: 'info'),
        new OA\Property(property: 'title', type: 'string', example: 'Mantenimiento programado'),
        new OA\Property(property: 'message', type: 'string', nullable: true, example: 'El sistema estará en mantenimiento a las 22:00.'),
        new OA\Property(property: 'data', type: 'object', nullable: true, example: ['module' => 'system']),
        new OA\Property(property: 'icon', type: 'string', nullable: true, example: 'bell'),
        new OA\Property(property: 'action_url', type: 'string', nullable: true, example: '/notifications'),
    ],
)]
class StoreNotificationRequestDummy {}

#[OA\Schema(
    schema: 'BulkDeleteNotificationsRequest',
    type: 'object',
    required: ['ids'],
    properties: [
        new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid')),
    ],
)]
class BulkDeleteNotificationsRequestDummy {}

#[OA\Schema(
    schema: 'NotificationStats',
    type: 'object',
    properties: [
        new OA\Property(property: 'total', type: 'integer', description: 'Total de notificaciones'),
        new OA\Property(property: 'unread', type: 'integer', description: 'No leídas'),
        new OA\Property(property: 'read_today', type: 'integer', description: 'Leídas hoy'),
        new OA\Property(property: 'created_today', type: 'integer', description: 'Creadas hoy'),
        new OA\Property(property: 'by_category', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'by_level', type: 'array', items: new OA\Items(type: 'object')),
    ],
)]
class NotificationStatsDummy {}

#[OA\Schema(
    schema: 'UnreadCount',
    type: 'object',
    properties: [
        new OA\Property(property: 'count', type: 'integer', description: 'Cantidad de notificaciones no leídas'),
    ],
)]
class UnreadCountDummy {}

#[OA\Schema(
    schema: 'DocumentAttachment',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'attachable_type', type: 'string'),
        new OA\Property(property: 'attachable_id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'original_name', type: 'string'),
        new OA\Property(property: 'mime_type', type: 'string', nullable: true),
        new OA\Property(property: 'size', type: 'integer'),
        new OA\Property(property: 'notes', type: 'string', nullable: true),
        new OA\Property(property: 'uploaded_by', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'download_url', type: 'string'),
        new OA\Property(property: 'preview_url', type: 'string'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
)]
class DocumentAttachmentDummy {}

#[OA\Schema(
    schema: 'DocumentTimelineItem',
    type: 'object',
    properties: [
        new OA\Property(property: 'type', type: 'string', enum: ['audit', 'inventory_movement', 'payment', 'collection', 'attachment', 'notification']),
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'occurred_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'user', type: 'string', nullable: true),
        new OA\Property(property: 'metadata', type: 'object'),
    ],
)]
class DocumentTimelineItemDummy {}

#[OA\Schema(
    schema: 'SystemSetting',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', readOnly: true),
        new OA\Property(property: 'group', type: 'string', enum: ['company', 'inventory', 'purchases', 'sales', 'transfers', 'notifications', 'dashboard', 'reports', 'audit', 'system']),
        new OA\Property(property: 'key', type: 'string', example: 'company_name'),
        new OA\Property(property: 'value', nullable: true, oneOf: [
            new OA\Schema(type: 'string'),
            new OA\Schema(type: 'integer'),
            new OA\Schema(type: 'number'),
            new OA\Schema(type: 'boolean'),
            new OA\Schema(type: 'object'),
            new OA\Schema(type: 'array', items: new OA\Items),
        ]),
        new OA\Property(property: 'type', type: 'string', enum: ['string', 'integer', 'decimal', 'boolean', 'json', 'date', 'time', 'email', 'url']),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'is_public', type: 'boolean'),
        new OA\Property(property: 'created_by', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'updated_by', type: 'string', format: 'uuid', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'deleted_at', type: 'string', format: 'date-time', nullable: true, readOnly: true),
    ],
)]
class SystemSettingDummy {}

#[OA\Schema(
    schema: 'StoreSystemSettingRequest',
    type: 'object',
    required: ['group', 'key', 'value', 'type'],
    properties: [
        new OA\Property(property: 'group', type: 'string', enum: ['company', 'inventory', 'purchases', 'sales', 'transfers', 'notifications', 'dashboard', 'reports', 'audit', 'system'], example: 'company'),
        new OA\Property(property: 'key', type: 'string', example: 'company_name'),
        new OA\Property(property: 'value', type: 'string', example: 'InventoryPro'),
        new OA\Property(property: 'type', type: 'string', enum: ['string', 'integer', 'decimal', 'boolean', 'json', 'date', 'time', 'email', 'url'], example: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'is_public', type: 'boolean', example: true),
    ],
)]
class StoreSystemSettingRequestDummy {}

#[OA\Schema(
    schema: 'UpdateSystemSettingRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'group', type: 'string', enum: ['company', 'inventory', 'purchases', 'sales', 'transfers', 'notifications', 'dashboard', 'reports', 'audit', 'system']),
        new OA\Property(property: 'key', type: 'string'),
        new OA\Property(property: 'value', nullable: true),
        new OA\Property(property: 'type', type: 'string', enum: ['string', 'integer', 'decimal', 'boolean', 'json', 'date', 'time', 'email', 'url']),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'is_public', type: 'boolean'),
    ],
)]
class UpdateSystemSettingRequestDummy {}

#[OA\Schema(
    schema: 'SystemSettingStats',
    type: 'object',
    properties: [
        new OA\Property(property: 'total', type: 'integer'),
        new OA\Property(property: 'public', type: 'integer'),
        new OA\Property(property: 'private', type: 'integer'),
        new OA\Property(property: 'trashed', type: 'integer'),
        new OA\Property(property: 'by_group', type: 'array', items: new OA\Items(type: 'object')),
        new OA\Property(property: 'by_type', type: 'array', items: new OA\Items(type: 'object')),
    ],
)]
class SystemSettingStatsDummy {}

#[OA\Schema(
    schema: 'StoreRoleRequest',
    type: 'object',
    required: ['name'],
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del rol'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'integer'), description: 'IDs de permisos'),
    ],
)]
class StoreRoleRequestDummy {}

#[OA\Schema(
    schema: 'UpdateRoleRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'name', type: 'string', description: 'Nombre del rol'),
        new OA\Property(property: 'description', type: 'string', nullable: true, description: 'Descripción'),
        new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'integer'), description: 'IDs de permisos'),
    ],
)]
class UpdateRoleRequestDummy {}

#[OA\Schema(
    schema: 'StoreAccountsPayableRequest',
    type: 'object',
    required: ['purchase_order_id'],
    properties: [
        new OA\Property(property: 'purchase_order_id', type: 'string', format: 'uuid', description: 'ID de la orden de compra'),
        new OA\Property(property: 'due_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
    ],
)]
class StoreAccountsPayableRequestDummy {}

#[OA\Schema(
    schema: 'StoreAccountsReceivableRequest',
    type: 'object',
    required: ['sale_id'],
    properties: [
        new OA\Property(property: 'sale_id', type: 'string', format: 'uuid', description: 'ID de la venta'),
        new OA\Property(property: 'due_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
    ],
)]
class StoreAccountsReceivableRequestDummy {}

#[OA\Schema(
    schema: 'StoreFinancialPaymentRequest',
    type: 'object',
    required: ['amount', 'paid_at', 'payment_method'],
    properties: [
        new OA\Property(property: 'amount', type: 'number', format: 'float', description: 'Monto del pago'),
        new OA\Property(property: 'paid_at', type: 'string', format: 'date-time', description: 'Fecha de pago'),
        new OA\Property(property: 'payment_method', type: 'string', description: 'Método de pago'),
        new OA\Property(property: 'reference', type: 'string', nullable: true, description: 'Referencia'),
        new OA\Property(property: 'notes', type: 'string', nullable: true, description: 'Notas'),
    ],
)]
class StoreFinancialPaymentRequestDummy {}

#[OA\Schema(
    schema: 'UpdateAccountsPayableRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'due_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
    ],
)]
class UpdateAccountsPayableRequestDummy {}

#[OA\Schema(
    schema: 'UpdateAccountsReceivableRequest',
    type: 'object',
    properties: [
        new OA\Property(property: 'due_at', type: 'string', format: 'date-time', nullable: true, description: 'Fecha de vencimiento'),
        new OA\Property(property: 'status', type: 'string', description: 'Estado'),
    ],
)]
class UpdateAccountsReceivableRequestDummy {}
