<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fanzine_issue_contributor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fanzine_issue_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('fanzine_contributor_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('role', 100)->default('Collaborateur');

            $table->timestamps();

            $table->unique(
                ['fanzine_issue_id', 'fanzine_contributor_id', 'role'],
                'fanzine_issue_contributor_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fanzine_issue_contributor');
    }
};
