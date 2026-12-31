<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();

            // Auteur de la fiche
            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Identification
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();

            // Type de profil
            $table->string('type')->default('solo');
            // solo, group, collective

            // Présentation
            $table->text('biography')->nullable();
            $table->json('genres')->nullable();

            // Images
            $table->string('profile_image')->nullable();
            $table->string('profile_image_alt')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('cover_image_alt')->nullable();

            // Localisation
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('country')->default('Canada');

            // Présence en ligne
            $table->string('website')->nullable();
            $table->json('social_links')->nullable();

            // Publication
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('is_featured');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artists');
    }
};
