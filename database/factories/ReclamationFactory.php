<?php

namespace Database\Factories;

use App\Models\Coproprietaire;
use App\Models\Reclamation;
use App\Models\Residence;
use App\Models\Apartment;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReclamationFactory extends Factory
{
    protected $model = Reclamation::class;

    public function definition(): array
    {
        return [
            'coproprietaire_id' => Coproprietaire::factory(),
            'residence_id' => Residence::factory(),
            'apartment_id' => Apartment::factory(),
            'title' => fake()->randomElement([
                'Fuite d\'eau dans la salle de bain',
                'Panne d\'ascenseur',
                'Bruit excessif',
                'Problème d\'éclairage couloir',
                'Demande de réparation porte garage',
                'Observation sur les parties communes',
                'Demande d\'amélioration',
            ]),
            'description' => fake()->paragraph(),
            'category' => fake()->randomElement(['plomberie', 'electricite', 'bruit', 'securite', 'autre']),
            'priority' => fake()->randomElement(['low', 'normal', 'high', 'urgent']),
            'status' => 'submitted',
            'attachment' => null,
            'syndic_response' => null,
            'resolved_at' => null,
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'resolved',
            'syndic_response' => fake()->sentence(),
            'resolved_at' => now(),
        ]);
    }

    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'urgent',
        ]);
    }
}