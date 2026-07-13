<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\SystemSetting;
use App\Services\Performance\CacheService;
use Illuminate\Database\Eloquent\Model;

class CacheInvalidationObserver
{
    /** @var array<int, string> */
    private const DOMAINS = [
        'dashboard',
        'reports',
        'stats',
    ];

    /** @var array<int, string> */
    private const SETTINGS_DOMAINS = [
        'settings',
    ];

    public function created(Model $model): void
    {
        $this->invalidateModel($model);
    }

    public function updated(Model $model): void
    {
        $this->invalidateModel($model);
    }

    public function deleted(Model $model): void
    {
        $this->invalidateModel($model);
    }

    public function restored(Model $model): void
    {
        $this->invalidateModel($model);
    }

    private function invalidateModel(Model $model): void
    {
        app(CacheService::class)->invalidateMany($model instanceof SystemSetting ? self::SETTINGS_DOMAINS : self::DOMAINS);
    }
}
