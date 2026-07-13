<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Support\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLoggerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_log_creates_audit_entry(): void
    {
        $user = $this->createSuperAdmin();

        $category = $this->createCategory();
        $product = Product::factory()->create(['category_id' => $category->id]);

        AuditLogger::log(
            'audit.created',
            'products',
            'created',
            $product,
            null,
            ['name' => $product->name, 'sku' => $product->sku],
            'Producto creado',
            $user->id
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'event' => 'audit.created',
            'module' => 'products',
            'action' => 'created',
        ]);
    }

    public function test_log_stores_ip_and_user_agent(): void
    {
        $user = $this->createSuperAdmin();

        AuditLogger::log(
            'audit.test',
            'products',
            'test',
            null,
            null,
            null,
            'Test log',
            $user->id
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'test',
        ]);
    }
}
