<?php

namespace Database\Factories;

use App\Models\Residence;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResidenceFactory extends Factory
{
    protected $model = Residence::class;

    public function definition(): array
    {
        return [
            'syndic_id' => User::factory()->syndic(),
            'name' => fake()->company() . ' Residence',
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'total_apartments' => fake()->numberBetween(10, 100),
            'description' => fake()->optional()->paragraph(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}