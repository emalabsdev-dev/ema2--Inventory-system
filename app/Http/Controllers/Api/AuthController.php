<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\ForgotPasswordAction;
use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Actions\Auth\ResetPasswordAction;
use App\Actions\Auth\UpdateProfileAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly LoginAction $loginAction,
        private readonly LogoutAction $logoutAction,
        private readonly UpdateProfileAction $updateProfileAction,
        private readonly ForgotPasswordAction $forgotPasswordAction,
        private readonly ResetPasswordAction $resetPasswordAction,
    ) {}

    public function login(Request $request): JsonResponse
    {
        /** @var array<string, string> $validated */
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = $this->loginAction->execute($validated);

        return response()->json([
            'message' => __('auth.login_success'),
            'user' => new UserResource($user->load('roles.permissions')),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->logoutAction->execute($request);

        return response()->json(['message' => __('auth.logout_success')]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($this->authService->getCurrentUser($request)),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:users,email,'.$request->user()?->id,
            'avatar' => 'sometimes|image|max:2048',
        ]);

        $user = $this->updateProfileAction->execute($request);

        return response()->json([
            'message' => __('auth.profile_updated'),
            'user' => new UserResource($user->load('roles.permissions')),
        ]);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        /** @var array<string, string> $validated */
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $message = $this->forgotPasswordAction->execute($validated);

        return response()->json(['message' => $message]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        /** @var array<string, string> $validated */
        $validated = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|confirmed',
        ]);

        $message = $this->resetPasswordAction->execute($validated);

        return response()->json(['message' => $message]);
    }
}
