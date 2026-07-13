<?php

declare(strict_types=1);

namespace App\Services\Role;

use App\Models\Role;
use App\Models\RoleMetadata;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class RoleService
{
    /** @return LengthAwarePaginator<int, Role>|Collection<int, Role> */
    public function listRoles(Request $request): LengthAwarePaginator|Collection
    {
        $roles = Role::query()
            ->with('permissions')
            ->with('metadata')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where('name', 'ilike', "%{$search}%");
            })
            ->orderBy(
                $request->string('sort_by', 'name')->toString(),
                $request->string('sort_dir', 'asc')->toString() === 'desc' ? 'desc' : 'asc'
            );

        if ($request->boolean('all')) {
            $roles = $roles->get();
        } else {
            $roles = $roles->paginate($request->integer('per_page', 15));
        }

        return $roles;
    }

    /** @param array<string, mixed> $validated */
    public function createRole(array $validated): Role
    {
        /** @var Role $role */
        $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);

        RoleMetadata::create([
            'role_id' => $role->id,
            'description' => $validated['description'] ?? null,
            'is_system' => false,
        ]);

        if (! empty($validated['permissions'])) {
            $role->syncPermissions((array) $validated['permissions']);
        }

        return $role;
    }

    public function showRole(Role $role): Role
    {
        return $role->load('permissions', 'metadata');
    }

    /** @param array<string, mixed> $validated */
    public function updateRole(Role $role, array $validated): Role
    {
        $role->loadMissing('metadata');

        if (isset($validated['name'])) {
            $role->update(['name' => $validated['name']]);
        }

        RoleMetadata::updateOrCreate(
            ['role_id' => $role->id],
            ['description' => $validated['description'] ?? null]
        );

        if (array_key_exists('permissions', $validated)) {
            $role->syncPermissions((array) ($validated['permissions'] ?? []));
        }

        return $role;
    }

    public function deleteRole(Role $role): void
    {
        $role->loadMissing('metadata');
        $role->delete();
    }
}
