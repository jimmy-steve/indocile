<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('album_artist', function (Blueprint $table) {
            $table->id();

            $table->foreignId('album_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('artist_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('role')->default('primary');

            $table->boolean('is_primary')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['album_id', 'artist_id']);
            $table->index(['album_id', 'is_primary']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('album_artist');
    }
};
