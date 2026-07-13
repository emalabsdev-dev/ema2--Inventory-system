<?php

namespace App\Console\Commands;

use App\Services\SystemHealthService;
use Illuminate\Console\Command;

class HealthCheckCommand extends Command
{
    protected $signature = 'app:health-check';

    protected $description = 'Check application health status';

    public function handle(SystemHealthService $health): int
    {
        $checks = $health->checks();

        $failed = array_filter(
            $checks,
            fn (array $check): bool => ! $check['passed']
        );

        foreach ($checks as $name => $result) {
            $status = $result['passed'] ? '<info>✓</info>' : '<error>✗</error>';
            $this->line(" {$status} {$name}: {$result['message']}");
        }

        if ($failed === []) {
            $this->newLine();
            $this->info('All health checks passed.');

            return self::SUCCESS;
        }

        $this->newLine();
        $this->error(count($failed).' health check(s) failed.');

        return self::FAILURE;
    }
}
