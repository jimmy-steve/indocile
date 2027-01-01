<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medias', function (Blueprint $table) {
            $table->id();

            // Informations du fichier
            $table->string('title')->nullable();
            $table->string('original_name');
            $table->string('file_name');
            $table->string('disk')->default('public');
            $table->string('path');

            // Informations techniques
            $table->string('mime_type', 150)->nullable();
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('size')->default(0);

            // Dimensions des images
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();

            // Informations éditoriales
            $table->string('alt_text')->nullable();
            $table->text('description')->nullable();

            // Gestion
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->boolean('is_archived')->default(false);

            // Métadonnées supplémentaires
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('mime_type', 'medias_mime_idx');
            $table->index('extension', 'medias_ext_idx');
            $table->index('is_archived', 'medias_archived_idx');
            $table->index('uploaded_by', 'medias_user_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
