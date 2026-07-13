<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\Services\User\UserService;

class CreateUserAction
{
    public function __construct(
        private readonly UserService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(array $validated): User
    {
        return $this->service->createUser($validated);
    }
}
