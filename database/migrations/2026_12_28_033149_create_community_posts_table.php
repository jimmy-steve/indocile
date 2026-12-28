<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('community_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('community_room_id')
                ->constrained('community_rooms')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('title', 180)->nullable();
            $table->text('body');
            $table->string('image_path')->nullable();
            $table->string('link_url', 2048)->nullable();

            $table->string('status', 30)->default('published');
            $table->boolean('is_pinned')->default(false);
            $table->boolean('allow_comments')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['community_room_id', 'status']);
            $table->index(['user_id', 'created_at']);
            $table->index(['is_pinned', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_posts');
    }
};
