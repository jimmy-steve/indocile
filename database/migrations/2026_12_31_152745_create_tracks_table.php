
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('album_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');

            $table->unsignedInteger('track_number');
            $table->unsignedInteger('disc_number')->default(1);

            $table->unsignedInteger('duration_seconds')->nullable();

            $table->string('isrc', 12)->nullable();

            $table->string('audio_url')->nullable();
            $table->string('external_url')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['album_id', 'disc_number', 'track_number']);
            $table->index('isrc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
