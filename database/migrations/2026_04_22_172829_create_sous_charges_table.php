<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sous_charges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('charge_id')
                  ->constrained()
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            $table->string('label', 150);           // Ex: Eau, Électricité, Gardien
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('charge_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sous_charges');
    }
};