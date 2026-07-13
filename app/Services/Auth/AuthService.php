<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /** @param array<string, string> $credentials */
    public function login(array $credentials): User
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        if ($user->status !== UserStatusEnum::ACTIVE) {
            throw ValidationException::withMessages([
                'email' => [__('auth.inactive')],
            ]);
        }

        Auth::guard('web')->login($user);

        request()->session()->regenerate();

        return $user;
    }

    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function getCurrentUser(Request $request): User
    {
        $user = $request->user();
        if ($user === null) {
            throw new \RuntimeException('User not authenticated');
        }

        return $user->load('roles.permissions');
    }

    public function updateProfile(Request $request): User
    {
        $user = $request->user();
        if ($user === null) {
            throw new \RuntimeException('User not authenticated');
        }

        if ($request->has('name')) {
            $name = $request->input('name');
            /** @var string $name */
            $user->name = $name;
        }

        if ($request->has('email')) {
            $email = $request->input('email');
            /** @var string $email */
            $user->email = $email;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            if ($path === false) {
                throw new \RuntimeException('Failed to store avatar');
            }
            $user->avatar = $path;
        }

        $user->save();

        return $user;
    }

    /** @param array<string, string> $data */
    public function forgotPassword(array $data): string
    {
        $status = Password::sendResetLink(
            ['email' => $data['email']]
        );
        /** @var string $status */
        if ($status !== Password::RESET_LINK_SENT) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return __($status);
    }

    /** @param array<string, string> $data */
    public function resetPassword(array $data): string
    {
        $status = Password::reset(
            $data,
            function (User $user, $password) {
                $user->forceFill([
                    'password' => $password,
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );
        /** @var string $status */
        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return __($status);
    }
}
