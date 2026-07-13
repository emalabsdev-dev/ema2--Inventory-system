<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AccountsReceivable;
use App\Models\User;

class AccountsReceivablePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('accounts-receivable.view');
    }

    public function view(User $user, AccountsReceivable $accountsReceivable): bool
    {
        return $user->can('accounts-receivable.view');
    }

    public function create(User $user): bool
    {
        return $user->can('accounts-receivable.create');
    }

    public function update(User $user, AccountsReceivable $accountsReceivable): bool
    {
        return $user->can('accounts-receivable.edit');
    }

    public function delete(User $user, AccountsReceivable $accountsReceivable): bool
    {
        return $user->can('accounts-receivable.delete');
    }

    public function restore(User $user, AccountsReceivable $accountsReceivable): bool
    {
        return $user->can('accounts-receivable.restore');
    }

    public function pay(User $user, AccountsReceivable $accountsReceivable): bool
    {
        return $user->can('accounts-receivable.pay');
    }
}
