<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fanzine_issues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fanzine_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title')->nullable();

            $table->unsignedInteger('issue_number');
            $table->unsignedInteger('volume_number')->default(1);

            $table->string('slug');

            $table->text('description')->nullable();

            $table->date('published_at')->nullable();

            $table->string('cover_image')->nullable();
            $table->string('cover_image_alt')->nullable();

            $table->string('pdf_file')->nullable();

            $table->unsignedInteger('page_count')->nullable();

            $table->string('status', 30)->default('draft');

            $table->boolean('is_free')->default(true);

            $table->unsignedInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['fanzine_id', 'volume_number', 'issue_number'],
                'fanzine_issue_number_unique'
            );

            $table->unique(
                ['fanzine_id', 'slug'],
                'fanzine_issue_slug_unique'
            );

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fanzine_issues');
    }
};
