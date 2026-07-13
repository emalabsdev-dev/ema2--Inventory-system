<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;

class UpdateProfileAction
{
    public function __construct(
        private readonly AuthService $service,
    ) {}

    public function execute(Request $request): User
    {
        return $this->service->updateProfile($request);
    }
}
