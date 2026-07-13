<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('roles.view');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->can('roles.view');
    }

    public function create(User $user): bool
    {
        return $user->can('roles.create');
    }

    public function update(User $user, Role $role): bool
    {
        if (! $user->can('roles.edit')) {
            return false;
        }

        $meta = $role->relationLoaded('metadata') ? $role->metadata : $role->metadata()->first();

        return $meta === null || ! $meta->is_system;
    }

    public function delete(User $user, Role $role): bool
    {
        if (! $user->can('roles.delete')) {
            return false;
        }

        $meta = $role->relationLoaded('metadata') ? $role->metadata : $role->metadata()->first();

        return $meta === null || ! $meta->is_system;
    }
}
