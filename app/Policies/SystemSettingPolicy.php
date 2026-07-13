<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\SystemSetting;
use App\Models\User;

class SystemSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('settings.view');
    }

    public function view(User $user, SystemSetting $systemSetting): bool
    {
        return $user->can('settings.view');
    }

    public function create(User $user): bool
    {
        return $user->can('settings.create');
    }

    public function update(User $user, SystemSetting $systemSetting): bool
    {
        return $user->can('settings.edit');
    }

    public function delete(User $user, SystemSetting $systemSetting): bool
    {
        return $user->can('settings.delete');
    }

    public function restore(User $user, SystemSetting $systemSetting): bool
    {
        return $user->can('settings.restore');
    }
}
