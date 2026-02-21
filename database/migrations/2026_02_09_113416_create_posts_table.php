<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->text('title')->nullable();
            $table->text('slug')->nullable();
            $table->text('caption')->nullable();
            $table->enum('type', ['image', 'video']);
            $table->string('file_path'); // Path file asli
            $table->string('thumbnail_path')->nullable(); // Penting untuk lazyload video agar ringan

            // Status untuk Admin (Pending, Active, Banned)
            $table->enum('status', ['pending', 'active', 'rejected'])->default('active');

            // Counter cache (Opsional tapi disarankan untuk performa scroll)
            $table->bigInteger('view_count')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
