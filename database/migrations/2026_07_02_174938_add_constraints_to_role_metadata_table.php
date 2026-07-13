<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('role_metadata', function (Blueprint $table) {
            $table->unique('role_id', 'role_metadata_role_id_unique');
            $table->index('is_system', 'role_metadata_is_system_index');
        });
    }

    public function down(): void
    {
        Schema::table('role_metadata', function (Blueprint $table) {
            $table->dropUnique('role_metadata_role_id_unique');
            $table->dropIndex('role_metadata_is_system_index');
        });
    }
};
