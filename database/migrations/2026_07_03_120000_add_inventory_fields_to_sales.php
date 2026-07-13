<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (! Schema::hasColumn('sales', 'warehouse_id')) {
                $table->foreignUuid('warehouse_id')->nullable()->after('client_id')->constrained('warehouses')->nullOnDelete();
            }

            if (! Schema::hasColumn('sales', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('status');
            }

            if (! Schema::hasColumn('sales', 'inventory_processed_at')) {
                $table->timestamp('inventory_processed_at')->nullable()->after('delivered_at');
                $table->index(['status', 'inventory_processed_at']);
            }
        });

        Schema::table('sale_items', function (Blueprint $table) {
            if (! Schema::hasColumn('sale_items', 'product_id')) {
                $table->foreignUuid('product_id')->nullable()->after('sale_id')->constrained('products')->nullOnDelete();
                $table->index('product_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'inventory_processed_at')) {
                $table->dropIndex(['status', 'inventory_processed_at']);
                $table->dropColumn('inventory_processed_at');
            }

            if (Schema::hasColumn('sales', 'delivered_at')) {
                $table->dropColumn('delivered_at');
            }

            if (Schema::hasColumn('sales', 'warehouse_id')) {
                $table->dropConstrainedForeignId('warehouse_id');
            }
        });
    }
};
