<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Services\Auth\AuthService;
use Illuminate\Http\Request;

class LogoutAction
{
    public function __construct(
        private readonly AuthService $service,
    ) {}

    public function execute(Request $request): void
    {
        $this->service->logout($request);
    }
}
