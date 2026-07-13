<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\StockCountStatusEnum;
use App\Models\StockCount;
use App\Models\User;

class StockCountPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('stock-counts.view');
    }

    public function view(User $user, StockCount $stockCount): bool
    {
        return $user->can('stock-counts.view');
    }

    public function create(User $user): bool
    {
        return $user->can('stock-counts.create');
    }

    public function update(User $user, StockCount $stockCount): bool
    {
        return $user->can('stock-counts.edit') && $stockCount->status !== StockCountStatusEnum::ADJUSTED;
    }

    public function delete(User $user, StockCount $stockCount): bool
    {
        return $user->can('stock-counts.delete') && $stockCount->status !== StockCountStatusEnum::ADJUSTED;
    }

    public function restore(User $user, StockCount $stockCount): bool
    {
        return $user->can('stock-counts.restore');
    }

    public function adjust(User $user, StockCount $stockCount): bool
    {
        return $user->can('stock-counts.adjust') && $stockCount->status !== StockCountStatusEnum::ADJUSTED;
    }
}
