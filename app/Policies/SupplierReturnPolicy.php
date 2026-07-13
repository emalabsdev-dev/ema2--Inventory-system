<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\ReturnStatusEnum;
use App\Models\SupplierReturn;
use App\Models\User;

class SupplierReturnPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('supplier-returns.view');
    }

    public function view(User $user, SupplierReturn $supplierReturn): bool
    {
        return $user->can('supplier-returns.view');
    }

    public function create(User $user): bool
    {
        return $user->can('supplier-returns.create');
    }

    public function update(User $user, SupplierReturn $supplierReturn): bool
    {
        return $user->can('supplier-returns.edit') && $supplierReturn->status !== ReturnStatusEnum::COMPLETED;
    }

    public function delete(User $user, SupplierReturn $supplierReturn): bool
    {
        return $user->can('supplier-returns.delete') && $supplierReturn->status !== ReturnStatusEnum::COMPLETED;
    }

    public function restore(User $user, SupplierReturn $supplierReturn): bool
    {
        return $user->can('supplier-returns.restore');
    }

    public function complete(User $user, SupplierReturn $supplierReturn): bool
    {
        return $user->can('supplier-returns.complete') && $supplierReturn->status !== ReturnStatusEnum::COMPLETED;
    }
}
