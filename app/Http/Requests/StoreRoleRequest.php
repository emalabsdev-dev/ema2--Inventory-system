<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreRoleRequest extends BaseRoleRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('roles.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
