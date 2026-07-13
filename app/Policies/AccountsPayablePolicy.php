<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AccountsPayable;
use App\Models\User;

class AccountsPayablePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('accounts-payable.view');
    }

    public function view(User $user, AccountsPayable $accountsPayable): bool
    {
        return $user->can('accounts-payable.view');
    }

    public function create(User $user): bool
    {
        return $user->can('accounts-payable.create');
    }

    public function update(User $user, AccountsPayable $accountsPayable): bool
    {
        return $user->can('accounts-payable.edit');
    }

    public function delete(User $user, AccountsPayable $accountsPayable): bool
    {
        return $user->can('accounts-payable.delete');
    }

    public function restore(User $user, AccountsPayable $accountsPayable): bool
    {
        return $user->can('accounts-payable.restore');
    }

    public function pay(User $user, AccountsPayable $accountsPayable): bool
    {
        return $user->can('accounts-payable.pay');
    }
}
