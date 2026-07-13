<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SystemHealthService
{
    /** @return array<string, array{passed: bool, message: string}> */
    public function checks(): array
    {
        return [
            'Database' => $this->database(),
            'Redis' => $this->redis(),
            'Queue' => $this->queue(),
            'Cache' => $this->cache(),
            'Storage' => $this->storage(),
            'Scheduler' => $this->scheduler(),
            'Health' => $this->configuration(),
            'OpenAPI' => $this->openApi(),
        ];
    }

    /** @return array{passed: bool, message: string} */
    private function database(): array
    {
        try {
            DB::connection()->getPdo();

            return ['passed' => true, 'message' => 'Connected'];
        } catch (\Throwable $e) {
            return ['passed' => false, 'message' => $e->getMessage()];
        }
    }

    /** @return array{passed: bool, message: string} */
    private function redis(): array
    {
        if (config('database.redis.client') === null) {
            return ['passed' => true, 'message' => 'Not configured'];
        }

        try {
            $redis = app('redis');
            $redis->connection()->ping();

            return ['passed' => true, 'message' => 'Connected'];
        } catch (\Throwable $e) {
            return ['passed' => false, 'message' => $e->getMessage()];
        }
    }

    /** @return array{passed: bool, message: string} */
    private function queue(): array
    {
        $connection = config('queue.default');

        return ['passed' => is_string($connection) && $connection !== '', 'message' => is_string($connection) ? $connection : 'Not configured'];
    }

    /** @return array{passed: bool, message: string} */
    private function cache(): array
    {
        try {
            $key = 'health_check_'.now()->timestamp.'_'.random_int(1000, 9999);
            Cache::put($key, true, 1);
            $retrieved = Cache::get($key);
            Cache::forget($key);

            return ['passed' => $retrieved === true, 'message' => $retrieved === true ? 'Read/write OK' : 'Read/write mismatch'];
        } catch (\Throwable $e) {
            return ['passed' => false, 'message' => $e->getMessage()];
        }
    }

    /** @return array{passed: bool, message: string} */
    private function storage(): array
    {
        try {
            $key = 'health_'.now()->timestamp.'_'.random_int(1000, 9999).'.tmp';
            Storage::disk('local')->put($key, 'ok');
            $exists = Storage::disk('local')->exists($key);
            Storage::disk('local')->delete($key);

            return ['passed' => $exists, 'message' => $exists ? 'Read/write OK' : 'Write failed'];
        } catch (\Throwable $e) {
            return ['passed' => false, 'message' => $e->getMessage()];
        }
    }

    /** @return array{passed: bool, message: string} */
    private function scheduler(): array
    {
        return ['passed' => true, 'message' => 'Configured via routes/console.php'];
    }

    /** @return array{passed: bool, message: string} */
    private function configuration(): array
    {
        $appKey = config('app.key');
        $appEnv = config('app.env');
        $appDebug = config('app.debug');
        $issues = [];

        if (! is_string($appKey) || $appKey === '') {
            $issues[] = 'APP_KEY not set';
        }

        if ($appEnv === 'production' && $appDebug === true) {
            $issues[] = 'APP_DEBUG must be false in production';
        }

        return ['passed' => $issues === [], 'message' => $issues === [] ? 'All checks passed' : implode('; ', $issues)];
    }

    /** @return array{passed: bool, message: string} */
    private function openApi(): array
    {
        $json = storage_path('api-docs/api-docs.json');
        $yaml = storage_path('api-docs/api-docs.yaml');

        if (! is_file($json) || ! is_file($yaml)) {
            return ['passed' => false, 'message' => 'Generated docs missing'];
        }

        return ['passed' => true, 'message' => 'Generated docs available'];
    }
}
