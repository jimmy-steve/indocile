<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fanzines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();

            $table->string('publisher')->nullable();
            $table->string('website')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('language', 50)->default('Français');

            $table->string('cover_image')->nullable();
            $table->string('cover_image_alt')->nullable();

            $table->string('status', 30)->default('draft');

            $table->boolean('is_featured')->default(false);

            $table->unsignedInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'name']);
            $table->index(['is_featured', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fanzines');
    }
};
