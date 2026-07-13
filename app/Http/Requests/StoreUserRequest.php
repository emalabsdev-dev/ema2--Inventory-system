<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreUserRequest extends BaseUserRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
