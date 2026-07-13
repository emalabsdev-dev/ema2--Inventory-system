<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\SystemHealthService;
use Illuminate\Console\Command;

class SystemStatusCommand extends Command
{
    protected $signature = 'app:system:status {--json : Output status as JSON}';

    protected $description = 'Show InventoryPro runtime status for production operations';

    public function handle(SystemHealthService $health): int
    {
        $checks = $health->checks();
        $payload = [
            'app' => [
                'name' => config('app.name'),
                'env' => config('app.env'),
                'debug' => config('app.debug'),
                'url' => config('app.url'),
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
            ],
            'connections' => [
                'database' => config('database.default'),
                'cache' => config('cache.default'),
                'queue' => config('queue.default'),
                'filesystem' => config('filesystems.default'),
            ],
            'checks' => $checks,
        ];

        if ($this->option('json') === true) {
            $this->line(json_encode($payload, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

            return $this->hasFailures($checks) ? self::FAILURE : self::SUCCESS;
        }

        $this->info('InventoryPro System Status');
        $this->table(['Key', 'Value'], [
            ['Environment', $this->configString('app.env')],
            ['Debug', config('app.debug') ? 'true' : 'false'],
            ['Database', $this->configString('database.default')],
            ['Redis', $this->configString('database.redis.client')],
            ['Queue', $this->configString('queue.default')],
            ['Cache', $this->configString('cache.default')],
            ['Storage', $this->configString('filesystems.default')],
        ]);

        $this->table(
            ['Check', 'Status', 'Message'],
            array_map(
                fn (string $name, array $result): array => [$name, $result['passed'] ? 'OK' : 'FAIL', $result['message']],
                array_keys($checks),
                $checks,
            )
        );

        return $this->hasFailures($checks) ? self::FAILURE : self::SUCCESS;
    }

    /** @param  array<string, array{passed: bool, message: string}>  $checks */
    private function hasFailures(array $checks): bool
    {
        return array_filter($checks, fn (array $check): bool => ! $check['passed']) !== [];
    }

    private function configString(string $key): string
    {
        $value = config($key);

        return is_scalar($value) ? (string) $value : '';
    }
}
