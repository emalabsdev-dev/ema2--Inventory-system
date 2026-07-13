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
            $table->string('payment_method', 40)->default('bank_transfer')->after('currency');
            $table->softDeletes();
            $table->index('status', 'purchase_orders_status_index');
            $table->index('payment_status', 'purchase_orders_payment_status_index');
            $table->index('order_date', 'purchase_orders_order_date_index');
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex('purchase_orders_status_index');
            $table->dropIndex('purchase_orders_payment_status_index');
            $table->dropIndex('purchase_orders_order_date_index');
            $table->dropSoftDeletes();
            $table->dropColumn('payment_method');
        });
    }
};
