<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateClientRequest extends BaseClientRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('clients.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
