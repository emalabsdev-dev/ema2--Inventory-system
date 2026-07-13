<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('status', 'users_status_index');
            $table->index('deleted_at', 'users_deleted_at_index');
        });

        Schema::table('personal_access_tokens', function (Blueprint $table) {
            $table->index('tokenable_id', 'personal_access_tokens_tokenable_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_status_index');
            $table->dropIndex('users_deleted_at_index');
        });

        Schema::table('personal_access_tokens', function (Blueprint $table) {
            $table->dropIndex('personal_access_tokens_tokenable_id_index');
        });
    }
};
