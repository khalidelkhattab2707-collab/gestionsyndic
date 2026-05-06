<?php

namespace Database\Factories;

use App\Models\Apartment;
use App\Models\Residence;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApartmentFactory extends Factory
{
    protected $model = Apartment::class;

    public function definition(): array
    {
        $floor = fake()->numberBetween(0, 10);
        return [
            'residence_id' => Residence::factory(),
            'number' => strtoupper(fake()->randomLetter()) . fake()->numberBetween(10, 99),
            'floor' => $floor,
            'surface_area' => fake()->numberBetween(30, 200),
            'quota_share' => fake()->randomFloat(2, 1, 10),
            'type' => fake()->randomElement(['Studio', 'F1', 'F2', 'F3', 'F4', 'F5']),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function studio(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'Studio',
            'surface_area' => fake()->numberBetween(20, 35),
        ]);
    }

    public function grand(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => fake()->randomElement(['F4', 'F5']),
            'surface_area' => fake()->numberBetween(100, 200),
        ]);
    }
}