<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateUserRequest extends BaseUserRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
