<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coproprietaires', function (Blueprint $table) {
            $table->id();

            // Lien optionnel vers un compte utilisateur (pour la connexion)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            // Syndic qui gère ce copropriétaire
            $table->foreignId('syndic_id')
                  ->constrained('users')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('email', 150)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('national_id', 50)->nullable();  // CIN / Passeport
            $table->text('address')->nullable();             // Adresse personnelle
            $table->text('notes')->nullable();               // Notes internes syndic
            $table->timestamps();

            $table->index('syndic_id');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coproprietaires');
    }
};