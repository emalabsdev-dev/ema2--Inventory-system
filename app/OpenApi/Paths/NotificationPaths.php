<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class NotificationPaths
{
    #[OA\Get(
        path: '/api/notifications',
        summary: 'Listar notificaciones',
        tags: ['Notificaciones'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Buscar por título o mensaje', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'category', in: 'query', description: 'Filtrar por categoría', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'level', in: 'query', description: 'Filtrar por nivel', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'type', in: 'query', description: 'Filtrar por tipo', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'is_read', in: 'query', description: 'Filtrar por leído/no leído (true/false)', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'date_from', in: 'query', description: 'Fecha desde', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'date_to', in: 'query', description: 'Fecha hasta', schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'sort_by', in: 'query', schema: new OA\Schema(type: 'string', default: 'created_at')),
            new OA\Parameter(name: 'sort_dir', in: 'query', schema: new OA\Schema(type: 'string', default: 'desc')),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', default: 15)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista paginada de notificaciones',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Notification')),
                ]),
            ),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 403, description: 'Sin permiso'),
        ],
    )]
    public function index(): void {}

    #[OA\Post(
        path: '/api/notifications',
        summary: 'Crear notificación',
        security: [['sanctum' => []]],
        tags: ['Notificaciones'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreNotificationRequest'),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Notificación creada',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'notification', ref: '#/components/schemas/Notification'),
                ]),
            ),
            new OA\Response(response: 422, description: 'Validación fallida'),
        ],
    )]
    public function store(): void {}

    #[OA\Get(
        path: '/api/notifications/unread-count',
        summary: 'Contar notificaciones no leídas',
        tags: ['Notificaciones'],
        responses: [
            new OA\Response(response: 200, description: 'Conteo de no leídas', content: new OA\JsonContent(ref: '#/components/schemas/UnreadCount')),
        ],
    )]
    public function unreadCount(): void {}

    #[OA\Get(
        path: '/api/notifications/stats',
        summary: 'Estadísticas de notificaciones',
        tags: ['Notificaciones'],
        responses: [
            new OA\Response(response: 200, description: 'Estadísticas', content: new OA\JsonContent(ref: '#/components/schemas/NotificationStats')),
        ],
    )]
    public function stats(): void {}

    #[OA\Get(
        path: '/api/notifications/export',
        summary: 'Exportar notificaciones',
        tags: ['Notificaciones'],
        parameters: [
            new OA\Parameter(name: 'format', in: 'query', description: 'Formato de exportación', schema: new OA\Schema(type: 'string', enum: ['csv', 'excel'], default: 'csv')),
            new OA\Parameter(name: 'category', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'level', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'is_read', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Archivo CSV o Excel compatible'),
        ],
    )]
    public function export(): void {}

    #[OA\Patch(
        path: '/api/notifications/{id}/mark-read',
        summary: 'Marcar notificación como leída',
        tags: ['Notificaciones'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Notificación marcada como leída'),
            new OA\Response(response: 404, description: 'No encontrada'),
        ],
    )]
    public function markAsRead(): void {}

    #[OA\Patch(
        path: '/api/notifications/mark-all-read',
        summary: 'Marcar todas como leídas',
        tags: ['Notificaciones'],
        responses: [
            new OA\Response(response: 200, description: 'Todas marcadas como leídas'),
        ],
    )]
    public function markAllAsRead(): void {}

    #[OA\Get(
        path: '/api/notifications/{notification}',
        summary: 'Ver detalle de notificación',
        tags: ['Notificaciones'],
        parameters: [
            new OA\Parameter(name: 'notification', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle de la notificación'),
            new OA\Response(response: 404, description: 'No encontrada'),
        ],
    )]
    public function show(): void {}

    #[OA\Delete(
        path: '/api/notifications/{notification}',
        summary: 'Eliminar notificación',
        tags: ['Notificaciones'],
        parameters: [
            new OA\Parameter(name: 'notification', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Notificación eliminada'),
            new OA\Response(response: 404, description: 'No encontrada'),
        ],
    )]
    public function destroy(): void {}

    #[OA\Delete(
        path: '/api/notifications/bulk',
        summary: 'Eliminar múltiples notificaciones',
        tags: ['Notificaciones'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'ids', type: 'array', items: new OA\Items(type: 'string', format: 'uuid'), example: ['01900000-0000-7000-8000-000000000001']),
                ]
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Notificaciones eliminadas'),
        ],
    )]
    public function bulkDelete(): void {}
}
