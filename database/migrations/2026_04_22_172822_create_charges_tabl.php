<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('residence_id')
                  ->constrained()
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->foreignId('syndic_id')
                  ->constrained('users')
                  ->restrictOnDelete()
                  ->cascadeOnUpdate();

            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0.00);

            // quota = par quote-part | equal = parts égales | manual = saisie libre
            $table->string('distribution_type', 30)->default('quota');

            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->date('due_date')->nullable();   // Date limite de paiement

            // draft = en préparation | active = répartie | closed = clôturée
            $table->string('status', 20)->default('draft');

            $table->timestamps();

            $table->index('residence_id');
            $table->index('status');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charges');
    }
};