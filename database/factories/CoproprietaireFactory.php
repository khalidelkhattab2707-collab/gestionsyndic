<?php

namespace Database\Factories;

use App\Models\Coproprietaire;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoproprietaireFactory extends Factory
{
    protected $model = Coproprietaire::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'syndic_id' => User::factory()->syndic(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->optional()->phoneNumber(),
            'national_id' => fake()->optional()->numerify('A########'),
            'address' => fake()->optional()->address(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function withoutUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
        ]);
    }
}