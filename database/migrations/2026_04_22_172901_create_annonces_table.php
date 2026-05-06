<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();

            $table->foreignId('syndic_id')
                  ->constrained('users')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // NULL = visible pour toutes les résidences
            $table->foreignId('residence_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            $table->string('title', 200);
            $table->text('content');

            // annonce | reunion | urgent | information
            $table->string('type', 30)->default('annonce');

            $table->dateTime('meeting_date')->nullable();       // Date de la réunion
            $table->string('meeting_location', 255)->nullable(); // Lieu de la réunion

            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index('syndic_id');
            $table->index('residence_id');
            $table->index('type');
            $table->index('is_published');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};