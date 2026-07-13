<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\Auth\AuthService;

class LoginAction
{
    public function __construct(
        private readonly AuthService $service,
    ) {}

    /** @param array<string, string> $credentials */
    public function execute(array $credentials): User
    {
        return $this->service->login($credentials);
    }
}
