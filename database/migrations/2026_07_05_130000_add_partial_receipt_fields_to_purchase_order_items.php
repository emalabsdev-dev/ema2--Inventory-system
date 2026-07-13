<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('purchase_order_items', 'received_quantity')) {
                $table->unsignedInteger('received_quantity')->default(0)->after('quantity');
            }

            if (! Schema::hasColumn('purchase_order_items', 'pending_quantity')) {
                $table->unsignedInteger('pending_quantity')->default(0)->after('received_quantity');
            }
        });

        DB::table('purchase_order_items')->where('pending_quantity', 0)->update([
            'pending_quantity' => DB::raw('quantity - received_quantity'),
        ]);
    }

    public function down(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_order_items', 'pending_quantity')) {
                $table->dropColumn('pending_quantity');
            }

            if (Schema::hasColumn('purchase_order_items', 'received_quantity')) {
                $table->dropColumn('received_quantity');
            }
        });
    }
};
