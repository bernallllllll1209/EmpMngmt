<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            // Check each column before adding to prevent duplicate errors
            if (!Schema::hasColumn('articles', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('articles', 'target_module')) {
                $table->string('target_module')->nullable();
            }
            if (!Schema::hasColumn('articles', 'view_count')) {
                $table->unsignedBigInteger('view_count')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'target_module', 'view_count']);
        });
    }
};