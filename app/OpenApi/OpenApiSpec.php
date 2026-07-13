<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    openapi: '3.1.0',
    info: new OA\Info(
        version: '1.0.0',
        title: 'InventoryPro API',
        description: 'Sistema de gestión de inventarios, ventas, compras y finanzas.',
        contact: new OA\Contact(
            name: 'InventoryPro Team',
            email: 'soporte@inventorypro.com',
        ),
    ),
    servers: [
        new OA\Server(url: '/', description: 'Local API server'),
    ],
    tags: [
        new OA\Tag(name: 'Autenticación', description: 'Login, logout, perfil de usuario'),
        new OA\Tag(name: 'Usuarios', description: 'Gestión de usuarios del sistema'),
        new OA\Tag(name: 'Roles', description: 'Gestión de roles y permisos'),
        new OA\Tag(name: 'Productos', description: 'Gestión de productos del catálogo'),
        new OA\Tag(name: 'Categorías', description: 'Gestión de categorías de productos'),
        new OA\Tag(name: 'Proveedores', description: 'Gestión de proveedores'),
        new OA\Tag(name: 'Clientes', description: 'Gestión de clientes'),
        new OA\Tag(name: 'Almacenes', description: 'Gestión de almacenes'),
        new OA\Tag(name: 'Inventario', description: 'Stock por almacén'),
        new OA\Tag(name: 'Movimientos', description: 'Movimientos de inventario'),
        new OA\Tag(name: 'Órdenes de Compra', description: 'Gestión de compras a proveedores'),
        new OA\Tag(name: 'Ventas', description: 'Gestión de ventas a clientes'),
        new OA\Tag(name: 'Transferencias', description: 'Transferencias entre almacenes'),
        new OA\Tag(name: 'Conteos Físicos', description: 'Conteos y ajustes de inventario'),
        new OA\Tag(name: 'Devoluciones Proveedor', description: 'Devoluciones a proveedores'),
        new OA\Tag(name: 'Devoluciones Cliente', description: 'Devoluciones de clientes'),
        new OA\Tag(name: 'Cuentas por Pagar', description: 'Gestión de cuentas por pagar'),
        new OA\Tag(name: 'Cuentas por Cobrar', description: 'Gestión de cuentas por cobrar'),
        new OA\Tag(name: 'Dashboard', description: 'Estadísticas y resúmenes'),
        new OA\Tag(name: 'Reportes', description: 'Centro de reportes empresariales y exportaciones'),
        new OA\Tag(name: 'Auditoría', description: 'Registro de auditoría del sistema'),
        new OA\Tag(name: 'Notificaciones', description: 'Notificaciones del sistema'),
        new OA\Tag(name: 'Documentos', description: 'Adjuntos documentales y timeline operativo'),
        new OA\Tag(name: 'Configuración', description: 'Centro empresarial de configuración funcional'),
        new OA\Tag(name: 'Sistema', description: 'Endpoints de salud y disponibilidad'),
    ],
)]
class OpenApiSpec {}
