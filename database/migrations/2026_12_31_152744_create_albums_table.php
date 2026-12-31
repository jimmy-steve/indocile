<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();

            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('record_label_id')
                ->nullable()
                ->constrained('record_labels')
                ->nullOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();

            $table->text('description')->nullable();

            $table->string('type')->default('album');

            $table->date('release_date')->nullable();

            $table->string('catalog_number')->nullable();

            $table->string('cover_image')->nullable();
            $table->string('cover_image_alt')->nullable();

            $table->string('format')->nullable();

            $table->string('status')->default('draft');

            $table->timestamp('published_at')->nullable();

            $table->boolean('is_featured')->default(false);

            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index('type');
            $table->index('status');
            $table->index('release_date');
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
