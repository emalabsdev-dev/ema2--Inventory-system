<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Role\CreateRoleAction;
use App\Actions\Role\DeleteRoleAction;
use App\Actions\Role\UpdateRoleAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use App\Services\Role\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RolesController extends Controller
{
    public function __construct(
        private readonly RoleService $roleService,
        private readonly CreateRoleAction $createRoleAction,
        private readonly UpdateRoleAction $updateRoleAction,
        private readonly DeleteRoleAction $deleteRoleAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Role::class);

        return RoleResource::collection($this->roleService->listRoles($request));
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $role = $this->createRoleAction->execute($request->validated());

        return response()->json([
            'message' => __('roles.created'),
            'role' => new RoleResource($role->load('permissions', 'metadata')),
        ], 201);
    }

    public function show(Role $role): JsonResponse
    {
        $this->authorize('view', $role);

        return response()->json([
            'role' => new RoleResource($this->roleService->showRole($role)),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $this->authorize('update', $role);

        $role = $this->updateRoleAction->execute($role, $request->validated());

        return response()->json([
            'message' => __('roles.updated'),
            'role' => new RoleResource($role->load('permissions', 'metadata')),
        ]);
    }

    public function destroy(Role $role): JsonResponse
    {
        $role->loadMissing('metadata');
        $this->authorize('delete', $role);

        $this->deleteRoleAction->execute($role);

        return response()->json(['message' => __('roles.deleted')]);
    }
}
