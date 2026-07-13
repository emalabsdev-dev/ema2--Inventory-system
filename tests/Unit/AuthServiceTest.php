<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\UserStatusEnum;
use App\Models\User;
use App\Services\Auth\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private AuthService $service;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new AuthService;
        $this->user = User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'status' => UserStatusEnum::ACTIVE,
        ]);
    }

    public function test_login_with_invalid_password_throws_exception(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->login([
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);
    }

    public function test_login_with_inactive_user_throws_exception(): void
    {
        $this->user->update(['status' => UserStatusEnum::INACTIVE]);

        $this->expectException(ValidationException::class);

        $this->service->login([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);
    }

    public function test_login_with_banned_user_throws_exception(): void
    {
        $this->user->update(['status' => UserStatusEnum::SUSPENDED]);

        $this->expectException(ValidationException::class);

        $this->service->login([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);
    }

    public function test_login_with_non_existent_user_throws_exception(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->login([
            'email' => 'nonexistent@example.com',
            'password' => 'password123',
        ]);
    }

    public function test_get_current_user_without_auth_throws_exception(): void
    {
        $this->expectException(\RuntimeException::class);

        $request = Request::create('/api/me', 'GET');
        $this->service->getCurrentUser($request);
    }

    public function test_update_profile_updates_name(): void
    {
        $this->actingAs($this->user);

        $request = Request::create('/api/profile', 'PUT', ['name' => 'Updated Name']);
        $request->setUserResolver(fn () => $this->user);

        $user = $this->service->updateProfile($request);

        $this->assertEquals('Updated Name', $user->name);
    }

    public function test_update_profile_updates_email(): void
    {
        $this->actingAs($this->user);

        $request = Request::create('/api/profile', 'PUT', ['email' => 'newemail@example.com']);
        $request->setUserResolver(fn () => $this->user);

        $user = $this->service->updateProfile($request);

        $this->assertEquals('newemail@example.com', $user->email);
    }
}
