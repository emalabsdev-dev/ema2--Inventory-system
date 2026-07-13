<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Services\Auth\AuthService;

class ForgotPasswordAction
{
    public function __construct(
        private readonly AuthService $service,
    ) {}

    /** @param array<string, string> $data */
    public function execute(array $data): string
    {
        return $this->service->forgotPassword($data);
    }
}
