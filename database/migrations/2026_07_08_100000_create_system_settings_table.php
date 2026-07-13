<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('group', 60);
            $table->string('key', 120);
            $table->json('value')->nullable();
            $table->string('type', 30);
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false);
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['group', 'key']);
            $table->index(['group', 'type']);
            $table->index(['is_public', 'group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
