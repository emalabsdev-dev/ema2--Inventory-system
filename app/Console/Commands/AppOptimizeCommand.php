<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class AppOptimizeCommand extends Command
{
    protected $signature = 'app:optimize {--routes : Include route cache. Fails if closure routes are present}';

    protected $description = 'Warm safe production caches for InventoryPro';

    public function handle(): int
    {
        foreach (['config:cache', 'event:cache', 'view:cache'] as $command) {
            $this->line("Running {$command}...");
            Artisan::call($command);
            $this->output->write(Artisan::output());
        }

        if ($this->option('routes') === true) {
            $this->line('Running route:cache...');
            Artisan::call('route:cache');
            $this->output->write(Artisan::output());
        } else {
            $this->warn('Skipped route:cache. Use --routes only after confirming there are no closure routes.');
        }

        $this->info('Application optimization completed.');

        return self::SUCCESS;
    }
}
