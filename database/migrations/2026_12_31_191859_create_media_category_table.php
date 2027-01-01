<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_category', function (Blueprint $table) {
            $table->id();

            $table->foreignId('media_id')
                ->constrained('medias')
                ->cascadeOnDelete();

            $table->foreignId('media_category_id')
                ->constrained('media_categories')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['media_id', 'media_category_id'],
                'media_cat_pair_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_category');
    }
};
