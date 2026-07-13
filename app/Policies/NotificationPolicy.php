<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('notifications.view');
    }

    public function view(User $user, Notification $notification): bool
    {
        return $user->can('notifications.view') && $user->id === $notification->user_id;
    }

    public function create(User $user): bool
    {
        return $user->can('notifications.create');
    }

    public function update(User $user, Notification $notification): bool
    {
        return $user->can('notifications.edit') && $user->id === $notification->user_id;
    }

    public function markRead(User $user): bool
    {
        return $user->can('notifications.mark-read');
    }

    public function markAllRead(User $user): bool
    {
        return $user->can('notifications.mark-all-read');
    }

    public function delete(User $user, ?Notification $notification = null): bool
    {
        if (! $user->can('notifications.delete')) {
            return false;
        }

        return $notification === null || $user->id === $notification->user_id;
    }

    public function restore(User $user, Notification $notification): bool
    {
        return $user->can('notifications.restore') && $user->id === $notification->user_id;
    }

    public function forceDelete(User $user, ?Notification $notification = null): bool
    {
        return $user->can('notifications.delete');
    }
}
