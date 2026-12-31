<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('directory_entry_id')
                ->nullable()
                ->constrained('directory_entries')
                ->nullOnDelete();

            // Identité
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->longText('description')->nullable();

            // Visuels
            $table->string('poster')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('cover_image_alt')->nullable();

            // Dates et horaires
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('timezone')->default('America/Toronto');
            $table->boolean('is_all_day')->default(false);

            // Informations du lieu
            $table->string('venue_name')->nullable();
            $table->string('venue_address')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('country')->default('Canada');

            // Billetterie et admission
            $table->string('admission_type')->default('free');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 3)->default('CAD');
            $table->string('ticket_url')->nullable();

            // Liens externes
            $table->string('website')->nullable();

            // Publication
            $table->string('status')->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();

            // Statistiques
            $table->unsignedInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index(['status', 'starts_at']);
            $table->index(['is_featured', 'status']);
            $table->index(['city', 'starts_at']);
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
