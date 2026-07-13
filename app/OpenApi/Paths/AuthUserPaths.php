<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class AuthUserPaths
{
    #[OA\Post(
        path: '/api/login',
        summary: 'Iniciar sesión',
        operationId: 'apiLogin',
        tags: ['Autenticación'],
        security: [],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/LoginRequest')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Autenticación exitosa', content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')),
            new OA\Response(response: 401, description: 'Credenciales inválidas', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function login(): void {}

    #[OA\Post(
        path: '/api/logout',
        summary: 'Cerrar sesión',
        operationId: 'apiLogout',
        tags: ['Autenticación'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Sesión cerrada', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function logout(): void {}

    #[OA\Get(
        path: '/api/me',
        summary: 'Obtener perfil del usuario autenticado',
        operationId: 'apiMe',
        tags: ['Autenticación'],
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Perfil del usuario', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function profileShow(): void {}

    #[OA\Post(
        path: '/api/forgot-password',
        summary: 'Solicitar restablecimiento de contraseña',
        operationId: 'apiForgotPassword',
        tags: ['Autenticación'],
        security: [],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Solicitud procesada', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function forgotPassword(): void {}

    #[OA\Post(
        path: '/api/reset-password',
        summary: 'Restablecer contraseña',
        operationId: 'apiResetPassword',
        tags: ['Autenticación'],
        security: [],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object')),
        responses: [
            new OA\Response(response: 200, description: 'Contraseña restablecida', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function resetPassword(): void {}

    #[OA\Put(
        path: '/api/profile',
        summary: 'Actualizar perfil del usuario autenticado',
        operationId: 'apiProfileUpdate',
        tags: ['Autenticación'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateUserRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Perfil actualizado', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function profileUpdate(): void {}

    #[OA\Get(
        path: '/api/users',
        summary: 'Listar usuarios',
        operationId: 'usersIndex',
        tags: ['Usuarios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'filter[name]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[email]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'filter[status]', in: 'query', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista de usuarios paginada', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
            new OA\Response(response: 401, description: 'No autenticado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'No autorizado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function usersIndex(): void {}

    #[OA\Post(
        path: '/api/users',
        summary: 'Crear usuario',
        operationId: 'usersStore',
        tags: ['Usuarios'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreUserRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Usuario creado', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function usersStore(): void {}

    #[OA\Get(
        path: '/api/users/{user}',
        summary: 'Mostrar detalle de usuario',
        operationId: 'usersShow',
        tags: ['Usuarios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del usuario', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 404, description: 'Usuario no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function usersShow(): void {}

    #[OA\Put(
        path: '/api/users/{user}',
        summary: 'Actualizar usuario',
        operationId: 'usersUpdate',
        tags: ['Usuarios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateUserRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Usuario actualizado', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function usersUpdate(): void {}

    #[OA\Delete(
        path: '/api/users/{user}',
        summary: 'Eliminar usuario',
        operationId: 'usersDestroy',
        tags: ['Usuarios'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Usuario eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 404, description: 'Usuario no encontrado', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function usersDestroy(): void {}

    #[OA\Get(
        path: '/api/roles',
        summary: 'Listar roles',
        operationId: 'rolesIndex',
        tags: ['Roles'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lista de roles paginada', content: new OA\JsonContent(ref: '#/components/schemas/PaginatedResponse')),
        ]
    )]
    public static function rolesIndex(): void {}

    #[OA\Post(
        path: '/api/roles',
        summary: 'Crear rol',
        operationId: 'rolesStore',
        tags: ['Roles'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreRoleRequest')),
        responses: [
            new OA\Response(response: 201, description: 'Rol creado', content: new OA\JsonContent(ref: '#/components/schemas/Role')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ]
    )]
    public static function rolesStore(): void {}

    #[OA\Get(
        path: '/api/roles/{role}',
        summary: 'Mostrar detalle del rol',
        operationId: 'rolesShow',
        tags: ['Roles'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detalle del rol', content: new OA\JsonContent(ref: '#/components/schemas/Role')),
        ]
    )]
    public static function rolesShow(): void {}

    #[OA\Put(
        path: '/api/roles/{role}',
        summary: 'Actualizar rol',
        operationId: 'rolesUpdate',
        tags: ['Roles'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateRoleRequest')),
        responses: [
            new OA\Response(response: 200, description: 'Rol actualizado', content: new OA\JsonContent(ref: '#/components/schemas/Role')),
        ]
    )]
    public static function rolesUpdate(): void {}

    #[OA\Delete(
        path: '/api/roles/{role}',
        summary: 'Eliminar rol',
        operationId: 'rolesDestroy',
        tags: ['Roles'],
        security: [['sanctum' => []]],
        parameters: [
            new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Rol eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public static function rolesDestroy(): void {}
}
