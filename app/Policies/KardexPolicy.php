<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

class KardexPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('kardex.view');
    }

    public function export(User $user): bool
    {
        return $user->can('kardex.export');
    }
}
