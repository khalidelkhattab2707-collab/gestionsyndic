<?php

namespace Database\Factories;

use App\Models\Annonce;
use App\Models\User;
use App\Models\Residence;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnonceFactory extends Factory
{
    protected $model = Annonce::class;

    public function definition(): array
    {
        return [
            'syndic_id' => User::factory()->syndic(),
            'residence_id' => Residence::factory(),
            'title' => fake()->randomElement([
                'Convocation assemblée générale',
                'Travaux de rénovation',
                'Information charge commune',
                'Nouvelle réglementation',
                'Horaire ramadan',
                'Réunion de voisinage',
            ]),
            'content' => fake()->paragraphs(2, true),
            'type' => fake()->randomElement(['annonce', 'reunion', 'urgent', 'information']),
            'meeting_date' => fake()->optional()->dateTimeBetween('+1 week', '+3 months'),
            'meeting_location' => fake()->optional()->sentence(),
            'is_published' => false,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    public function reunion(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'reunion',
            'meeting_date' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'meeting_location' => fake()->sentence(),
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'urgent',
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    public function global(): static
    {
        return $this->state(fn (array $attributes) => [
            'residence_id' => null,
        ]);
    }
}