<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artist_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('group_id')
                ->constrained('artists')
                ->cascadeOnDelete();

            $table->foreignId('member_id')
                ->constrained('artists')
                ->cascadeOnDelete();

            $table->string('role')->nullable();
            $table->string('instrument')->nullable();

            $table->date('joined_at')->nullable();
            $table->date('left_at')->nullable();

            $table->boolean('is_current')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['group_id', 'is_current']);
            $table->index('member_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artist_members');
    }
};
