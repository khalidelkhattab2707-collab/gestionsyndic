<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('coproprietaire_id')
                  ->constrained()
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('residence_id')
                  ->constrained()
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('apartment_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            $table->string('title', 200);
            $table->text('description');
            $table->string('category', 80)->nullable();  // Plomberie, Électricité...

            // low | normal | high | urgent
            $table->string('priority', 20)->default('normal');

            // submitted | in_progress | resolved | closed
            $table->string('status', 30)->default('submitted');

            $table->string('attachment', 255)->nullable();  // Chemin fichier joint
            $table->text('syndic_response')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index('coproprietaire_id');
            $table->index('residence_id');
            $table->index('status');
            $table->index('priority');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};