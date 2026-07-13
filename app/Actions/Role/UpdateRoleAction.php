<?php

declare(strict_types=1);

namespace App\Actions\Role;

use App\Models\Role;
use App\Services\Role\RoleService;

class UpdateRoleAction
{
    public function __construct(
        private readonly RoleService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(Role $role, array $validated): Role
    {
        return $this->service->updateRole($role, $validated);
    }
}
