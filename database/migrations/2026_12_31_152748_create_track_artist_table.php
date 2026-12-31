<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('track_artist', function (Blueprint $table) {
            $table->id();

            $table->foreignId('track_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('artist_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('role')->default('performer');

            $table->string('instrument')->nullable();

            $table->string('credited_as')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['track_id', 'role']);
            $table->index('artist_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('track_artist');
    }
};
