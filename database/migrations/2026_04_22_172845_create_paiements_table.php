<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('charge_coproprietaire_id')
                  ->constrained('charge_coproprietaire')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('coproprietaire_id')
                  ->constrained()
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            // Syndic qui a enregistré le paiement
            $table->foreignId('syndic_id')
                  ->constrained('users')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->decimal('amount_paid', 12, 2);
            $table->date('payment_date');

            // cash | virement | cheque | en_ligne
            $table->string('payment_method', 50)->default('cash');

            $table->string('reference', 100)->nullable();         // N° chèque ou virement
            $table->string('receipt_number', 50)->nullable()->unique(); // REC-2025-00001
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('coproprietaire_id');
            $table->index('payment_date');
            $table->index('charge_coproprietaire_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
