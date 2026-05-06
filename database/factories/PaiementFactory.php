<?php

namespace Database\Factories;

use App\Models\ChargeCoproprietaire as ChargeCop;
use App\Models\Coproprietaire;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaiementFactory extends Factory
{
    protected $model = Paiement::class;

    public function definition(): array
    {
        return [
            'charge_coproprietaire_id' => ChargeCop::factory(),
            'coproprietaire_id' => Coproprietaire::factory(),
            'syndic_id' => User::factory()->syndic(),
            'amount_paid' => fake()->numberBetween(100, 5000),
            'payment_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'payment_method' => fake()->randomElement(['cash', 'virement', 'cheque', 'en_ligne']),
            'reference' => fake()->optional()->numerify('REF-#####'),
            'receipt_number' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Paiement $paiement) {
            if (!$paiement->receipt_number) {
                $paiement->receipt_number = Paiement::generateReceiptNumber();
                $paiement->save();
            }
        });
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'cash',
        ]);
    }

    public function virement(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'virement',
        ]);
    }
}