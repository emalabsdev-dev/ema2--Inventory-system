<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateRoleRequest extends BaseRoleRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('roles.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
