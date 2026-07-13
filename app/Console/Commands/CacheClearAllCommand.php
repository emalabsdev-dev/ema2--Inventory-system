<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Performance\CacheService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class CacheClearAllCommand extends Command
{
    protected $signature = 'app:cache:clear-all';

    protected $description = 'Clear Laravel, permission and InventoryPro runtime caches';

    public function handle(CacheService $cacheService): int
    {
        foreach (['optimize:clear', 'cache:clear', 'config:clear', 'route:clear', 'view:clear', 'event:clear'] as $command) {
            $this->line("Running {$command}...");
            Artisan::call($command);
            $this->output->write(Artisan::output());
        }

        Artisan::call('permission:cache-reset');
        $this->output->write(Artisan::output());

        $cacheService->invalidateMany(['dashboard', 'reports', 'stats']);
        $this->info('All application caches were cleared.');

        return self::SUCCESS;
    }
}
