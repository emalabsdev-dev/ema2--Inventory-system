<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ReturnStatusEnum;
use App\Models\CustomerReturn;
use App\Models\User;

class CustomerReturnPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('customer-returns.view');
    }

    public function view(User $user, CustomerReturn $customerReturn): bool
    {
        return $user->can('customer-returns.view');
    }

    public function create(User $user): bool
    {
        return $user->can('customer-returns.create');
    }

    public function update(User $user, CustomerReturn $customerReturn): bool
    {
        return $user->can('customer-returns.edit') && $customerReturn->status !== ReturnStatusEnum::COMPLETED;
    }

    public function delete(User $user, CustomerReturn $customerReturn): bool
    {
        return $user->can('customer-returns.delete') && $customerReturn->status !== ReturnStatusEnum::COMPLETED;
    }

    public function restore(User $user, CustomerReturn $customerReturn): bool
    {
        return $user->can('customer-returns.restore');
    }

    public function complete(User $user, CustomerReturn $customerReturn): bool
    {
        return $user->can('customer-returns.complete') && $customerReturn->status !== ReturnStatusEnum::COMPLETED;
    }
}
