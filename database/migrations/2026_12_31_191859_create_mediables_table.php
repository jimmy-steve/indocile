<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mediables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('media_id')
                ->constrained('medias')
                ->cascadeOnDelete();

            // Relation polymorphique
            $table->string('mediable_type');
            $table->unsignedBigInteger('mediable_id');

            // Organisation du média dans le contenu
            $table->string('collection_name')->default('default');
            $table->unsignedInteger('sort_order')->default(0);

            // Personnalisation selon le contenu
            $table->string('alt_text_override')->nullable();
            $table->boolean('is_featured')->default(false);

            $table->timestamps();

            $table->index(
                ['mediable_type', 'mediable_id'],
                'mediables_target_idx'
            );

            $table->unique(
                [
                    'media_id',
                    'mediable_type',
                    'mediable_id',
                    'collection_name'
                ],
                'mediables_unique_link'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mediables');
    }
};
