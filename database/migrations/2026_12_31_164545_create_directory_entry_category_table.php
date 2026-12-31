<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('directory_entry_category', function (Blueprint $table) {
            $table->id();

            $table->foreignId('directory_entry_id')
                ->constrained('directory_entries')
                ->cascadeOnDelete();

            $table->foreignId('directory_category_id')
                ->constrained('directory_categories')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['directory_entry_id', 'directory_category_id'],
                'dir_entry_cat_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('directory_entry_category');
    }
};
