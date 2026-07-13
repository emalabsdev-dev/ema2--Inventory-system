<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\UserStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

abstract class BaseUserRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255', Rule::unique('users')->ignore($this->route('user'))],
            'password' => [$required, 'string', Password::defaults()],
            'avatar' => ['sometimes', 'image', 'max:2048'],
            'status' => [$required, Rule::enum(UserStatusEnum::class)],
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ];
    }

    abstract protected function isStore(): bool;
}
