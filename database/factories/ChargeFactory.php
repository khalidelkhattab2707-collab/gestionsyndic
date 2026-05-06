<?php

namespace Database\Factories;

use App\Models\Charge;
use App\Models\Residence;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChargeFactory extends Factory
{
    protected $model = Charge::class;

    public function definition(): array
    {
        return [
            'residence_id' => Residence::factory(),
            'syndic_id' => User::factory()->syndic(),
            'title' => fake()->randomElement([
                'Charge de copropriété 2024',
                'Fonds de travaux',
                'Assurance immeuble',
                'Eau et électricité communs',
                'Entretien parties communes',
                'Honoraires syndic',
            ]),
            'description' => fake()->optional()->paragraph(),
            'total_amount' => fake()->numberBetween(5000, 100000),
            'distribution_type' => fake()->randomElement(['quota', 'equal', 'manual']),
            'period_start' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'period_end' => fake()->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('+1 week', '+3 months')->format('Y-m-d'),
            'status' => fake()->randomElement(['draft', 'active']),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'closed',
        ]);
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Charge $charge) {
            if (fake()->boolean(70)) {
                SousChargeFactory::new()->count(fake()->numberBetween(1, 5))->for($charge, 'charge')->create();
            }
        });
    }
}