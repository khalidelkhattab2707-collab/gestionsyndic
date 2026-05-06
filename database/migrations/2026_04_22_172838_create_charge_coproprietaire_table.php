<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charge_coproprietaire', function (Blueprint $table) {
            $table->id();

            $table->foreignId('charge_id')
                  ->constrained()
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('coproprietaire_id')
                  ->constrained()
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('apartment_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

            $table->decimal('amount_due', 12, 2)->default(0.00);   // Montant à payer
            $table->decimal('amount_paid', 12, 2)->default(0.00);  // Montant payé (calculé)
            $table->decimal('balance', 12, 2)->default(0.00);      // Reste à payer (calculé)

            // pending | partial | paid | overdue
            $table->string('status', 20)->default('pending');

            $table->timestamps();

            $table->unique(['charge_id', 'coproprietaire_id'], 'charge_copro_unique');
            $table->index('coproprietaire_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charge_coproprietaire');
    }
};