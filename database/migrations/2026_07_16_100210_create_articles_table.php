<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('category')->default('General'); // Or foreignId('category_id')->nullable()->constrained()
            $table->string('target_module')->nullable();
            $table->string('tags')->nullable(); // Stored as comma-separated or JSON
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('view_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};