<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use App\Services\User\UserService;

class DeleteUserAction
{
    public function __construct(
        private readonly UserService $service,
    ) {}

    public function execute(User $user): void
    {
        $this->service->deleteUser($user);
    }
}
