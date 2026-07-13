<?php

declare(strict_types=1);

namespace App\Actions\Role;

use App\Models\Role;
use App\Services\Role\RoleService;

class CreateRoleAction
{
    public function __construct(
        private readonly RoleService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(array $validated): Role
    {
        return $this->service->createRole($validated);
    }
}
