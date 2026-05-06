<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apartment_coproprietaire', function (Blueprint $table) {
            $table->id();

            $table->foreignId('apartment_id')
                  ->constrained()
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('coproprietaire_id')
                  ->constrained()
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();

            // owner = propriétaire, tenant = locataire, co-owner = co-propriétaire
            $table->string('ownership_type', 50)->default('owner');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['apartment_id', 'coproprietaire_id', 'ownership_type'], 'apt_copro_type_unique');
            $table->index('coproprietaire_id');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apartment_coproprietaire');
    }
};