<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('residence_id')
                  ->constrained()
                  ->cascadeOnDelete()
                  ->cascadeOnUpdate();
            $table->string('number', 20);           // Ex: A101, B202
            $table->integer('floor')->default(0);
            $table->decimal('surface_area', 8, 2)->nullable();  // m²
            $table->decimal('quota_share', 8, 4)->nullable();   // % (0 à 100)
            $table->string('type', 50)->nullable();             // F1, F2, Studio...
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['residence_id', 'number']);
            $table->index('residence_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};