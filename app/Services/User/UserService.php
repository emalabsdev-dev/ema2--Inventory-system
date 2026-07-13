<?php

declare(strict_types=1);

namespace App\Services\User;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class UserService
{
    /** @return LengthAwarePaginator<int, User> */
    public function listUsers(Request $request): LengthAwarePaginator
    {
        return User::query()
            ->with('roles.permissions')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->orderBy(
                $request->string('sort_by', 'created_at')->toString(),
                $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc'
            )
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, mixed> $validated */
    public function createUser(array $validated): User
    {
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'status' => $validated['status'] ?? 'active',
        ]);

        if (! empty($validated['roles'])) {
            $user->syncRoles((array) $validated['roles']);
        }

        return $user;
    }

    /** @param array<string, mixed> $validated */
    public function updateUser(User $user, array $validated): User
    {
        $fillable = array_filter([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'status' => $validated['status'] ?? null,
        ], static fn ($v) => $v !== null);

        if (isset($validated['password'])) {
            $fillable['password'] = $validated['password'];
        }

        if ($fillable !== []) {
            $user->update($fillable);
        }

        if (array_key_exists('roles', $validated)) {
            $user->syncRoles((array) ($validated['roles'] ?? []));
        }

        return $user;
    }

    public function deleteUser(User $user): void
    {
        $user->delete();
    }
}
