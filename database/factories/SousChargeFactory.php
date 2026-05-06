<?php

namespace Database\Factories;

use App\Models\Charge;
use App\Models\SousCharge;
use Illuminate\Database\Eloquent\Factories\Factory;

class SousChargeFactory extends Factory
{
    protected $model = SousCharge::class;

    public function definition(): array
    {
        $charge = Charge::factory();
        return [
            'charge_id' => $charge,
            'label' => fake()->randomElement([
                'Eau',
                'Electricité',
                'Ascenseur',
                'Nettoyage',
                'Jardinage',
                'Sécurité',
                'Assurance',
                'Fonds de réserve',
                'Honoraires syndic',
            ]),
            'amount' => fake()->numberBetween(500, 10000),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function forCharge(Charge $charge): static
    {
        return $this->state(fn (array $attributes) => [
            'charge_id' => $charge->id,
        ]);
    }
}