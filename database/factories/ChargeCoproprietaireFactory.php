<?php

namespace Database\Factories;

use App\Models\Charge;
use App\Models\ChargeCoproprietaire;
use App\Models\Coproprietaire;
use App\Models\Apartment;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChargeCoproprietaireFactory extends Factory
{
    protected $model = ChargeCoproprietaire::class;

    public function definition(): array
    {
        return [
            'charge_id' => Charge::factory(),
            'coproprietaire_id' => Coproprietaire::factory(),
            'apartment_id' => Apartment::factory(),
            'amount_due' => fake()->numberBetween(500, 5000),
            'amount_paid' => 0,
            'balance' => fake()->numberBetween(500, 5000),
            'status' => 'pending',
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'amount_paid' => $attributes['amount_due'],
            'balance' => 0,
            'status' => 'paid',
        ]);
    }

    public function partial(): static
    {
        return $this->state(fn (array $attributes) => [
            'amount_paid' => fake()->numberBetween(100, $attributes['amount_due'] - 1),
            'balance' => fake()->numberBetween(100, 500),
            'status' => 'partial',
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'amount_paid' => 0,
            'balance' => $attributes['amount_due'],
            'status' => 'overdue',
        ]);
    }
}