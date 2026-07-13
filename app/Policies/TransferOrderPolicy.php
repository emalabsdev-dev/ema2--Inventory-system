<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TransferOrder;
use App\Models\User;

class TransferOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('transfers.view');
    }

    public function view(User $user, TransferOrder $transferOrder): bool
    {
        return $user->can('transfers.view');
    }

    public function create(User $user): bool
    {
        return $user->can('transfers.create');
    }

    public function update(User $user, TransferOrder $transferOrder): bool
    {
        return $user->can('transfers.edit') || $user->can('transfers.approve');
    }

    public function delete(User $user, TransferOrder $transferOrder): bool
    {
        return $user->can('transfers.delete');
    }

    public function restore(User $user, TransferOrder $transferOrder): bool
    {
        return $user->can('transfers.restore');
    }
}
