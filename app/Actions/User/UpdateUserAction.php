<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\Services\User\UserService;

class UpdateUserAction
{
    public function __construct(
        private readonly UserService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(User $user, array $validated): User
    {
        return $this->service->updateUser($user, $validated);
    }
}
