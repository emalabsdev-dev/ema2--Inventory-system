<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->foreignUuid('warehouse_id')->nullable()->after('supplier_id')->constrained('warehouses')->nullOnDelete();
            $table->timestamp('received_at')->nullable()->after('status');
            $table->timestamp('inventory_processed_at')->nullable()->after('received_at');
            $table->index(['status', 'inventory_processed_at']);
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->foreignUuid('product_id')->nullable()->after('purchase_order_id')->constrained('products')->nullOnDelete();
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex(['status', 'inventory_processed_at']);
            $table->dropColumn(['received_at', 'inventory_processed_at']);
            $table->dropConstrainedForeignId('warehouse_id');
        });
    }
};
