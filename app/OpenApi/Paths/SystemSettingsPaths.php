<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class SystemSettingsPaths
{
    #[OA\Get(
        path: '/api/settings',
        summary: 'Listar configuraciones del sistema',
        tags: ['Configuración'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'group', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'type', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'is_public', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'trashed', in: 'query', schema: new OA\Schema(type: 'boolean')),
            new OA\Parameter(name: 'sort_by', in: 'query', schema: new OA\Schema(type: 'string', default: 'group')),
            new OA\Parameter(name: 'sort_dir', in: 'query', schema: new OA\Schema(type: 'string', default: 'asc')),
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer', default: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista paginada', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/SystemSetting'))])),
            new OA\Response(response: 401, description: 'No autenticado'),
            new OA\Response(response: 403, description: 'Sin permiso'),
        ],
    )]
    public function index(): void {}

    #[OA\Post(
        path: '/api/settings',
        summary: 'Crear configuracion funcional',
        tags: ['Configuración'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreSystemSettingRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Configuracion creada', content: new OA\JsonContent(properties: [new OA\Property(property: 'setting', ref: '#/components/schemas/SystemSetting')])),
            new OA\Response(response: 422, description: 'Validacion fallida'),
        ],
    )]
    public function store(): void {}

    #[OA\Get(
        path: '/api/settings/stats',
        summary: 'Estadisticas de configuraciones',
        tags: ['Configuración'],
        responses: [new OA\Response(response: 200, description: 'Estadisticas', content: new OA\JsonContent(ref: '#/components/schemas/SystemSettingStats'))],
    )]
    public function stats(): void {}

    #[OA\Get(
        path: '/api/settings/{systemSetting}',
        summary: 'Ver configuracion',
        tags: ['Configuración'],
        parameters: [new OA\Parameter(name: 'systemSetting', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 200, description: 'Detalle', content: new OA\JsonContent(properties: [new OA\Property(property: 'setting', ref: '#/components/schemas/SystemSetting')]))],
    )]
    public function show(): void {}

    #[OA\Put(
        path: '/api/settings/{systemSetting}',
        summary: 'Actualizar configuracion',
        tags: ['Configuración'],
        parameters: [new OA\Parameter(name: 'systemSetting', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSystemSettingRequest')),
        responses: [new OA\Response(response: 200, description: 'Actualizada')],
    )]
    public function update(): void {}

    #[OA\Patch(
        path: '/api/settings/{systemSetting}',
        summary: 'Actualizar parcialmente configuracion',
        tags: ['Configuración'],
        parameters: [new OA\Parameter(name: 'systemSetting', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateSystemSettingRequest')),
        responses: [new OA\Response(response: 200, description: 'Actualizada')],
    )]
    public function patchUpdate(): void {}

    #[OA\Delete(
        path: '/api/settings/{systemSetting}',
        summary: 'Eliminar configuracion',
        tags: ['Configuración'],
        parameters: [new OA\Parameter(name: 'systemSetting', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 200, description: 'Eliminada')],
    )]
    public function destroy(): void {}

    #[OA\Post(
        path: '/api/settings/{id}/restore',
        summary: 'Restaurar configuracion eliminada',
        tags: ['Configuración'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))],
        responses: [new OA\Response(response: 200, description: 'Restaurada')],
    )]
    public function restore(): void {}
}
