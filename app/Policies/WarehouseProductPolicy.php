<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\WarehouseProduct;

class WarehouseProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('warehouse-products.view');
    }

    public function view(User $user, WarehouseProduct $warehouseProduct): bool
    {
        return $user->can('warehouse-products.view');
    }

    public function create(User $user): bool
    {
        return $user->can('warehouse-products.create');
    }

    public function update(User $user, WarehouseProduct $warehouseProduct): bool
    {
        return $user->can('warehouse-products.edit');
    }

    public function delete(User $user, WarehouseProduct $warehouseProduct): bool
    {
        return $user->can('warehouse-products.delete');
    }

    public function restore(User $user, WarehouseProduct $warehouseProduct): bool
    {
        return $user->can('warehouse-products.restore');
    }
}
