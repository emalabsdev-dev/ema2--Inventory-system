<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Performance\CacheService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CacheServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_remember_reuses_cached_value_for_equivalent_parts_order(): void
    {
        $service = new CacheService;
        $calls = 0;

        $first = $service->remember('reports', ['b' => 2, 'a' => ['d' => 4, 'c' => 3]], 300, function () use (&$calls): string {
            $calls++;

            return 'cached-value';
        });

        $second = $service->remember('reports', ['a' => ['c' => 3, 'd' => 4], 'b' => 2], 300, function () use (&$calls): string {
            $calls++;

            return 'new-value';
        });

        $this->assertSame('cached-value', $first);
        $this->assertSame('cached-value', $second);
        $this->assertSame(1, $calls);
    }

    public function test_invalidate_bumps_domain_version_and_recomputes_value(): void
    {
        $service = new CacheService;

        $this->assertSame('before', $service->remember('dashboard', ['range' => 'month'], 300, fn (): string => 'before'));

        $service->invalidate('dashboard');

        $this->assertSame('after', $service->remember('dashboard', ['range' => 'month'], 300, fn (): string => 'after'));
    }

    public function test_invalidate_many_bumps_multiple_domains_independently(): void
    {
        $service = new CacheService;

        $service->remember('dashboard', ['key' => 'x'], 300, fn (): string => 'dashboard-old');
        $service->remember('reports', ['key' => 'x'], 300, fn (): string => 'reports-old');
        $service->remember('settings', ['key' => 'x'], 300, fn (): string => 'settings-old');

        $service->invalidateMany(['dashboard', 'reports']);

        $this->assertSame('dashboard-new', $service->remember('dashboard', ['key' => 'x'], 300, fn (): string => 'dashboard-new'));
        $this->assertSame('reports-new', $service->remember('reports', ['key' => 'x'], 300, fn (): string => 'reports-new'));
        $this->assertSame('settings-old', $service->remember('settings', ['key' => 'x'], 300, fn (): string => 'settings-new'));
    }
}
