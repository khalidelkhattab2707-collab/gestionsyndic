<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Residence;
use App\Models\Apartment;
use App\Models\Coproprietaire;
use App\Models\Charge;
use App\Models\SousCharge;
use App\Models\ChargeCoproprietaire;
use App\Models\Paiement;
use App\Models\Reclamation;
use App\Models\Annonce;
use Database\Factories\AnnonceFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $syndic = User::factory()->syndic()->create([
            'name' => 'Ahmed Syndic',
            'email' => 'syndic@example.com',
        ]);

        User::factory()->count(5)->create();

        $residences = Residence::factory()->count(3)->for($syndic, 'syndic')->create();

        $coproprietaires = [];
        for ($i = 0; $i < 10; $i++) {
            $coproprietaires[] = Coproprietaire::factory()->for($syndic, 'syndic')->create();
        }

        foreach ($residences as $residence) {
            $apartments = Apartment::factory()->count(fake()->numberBetween(5, 15))->for($residence, 'residence')->create();

            foreach ($apartments as $apartment) {
                $randomCopro = fake()->randomElement($coproprietaires);
                $apartment->coproprietaires()->attach($randomCopro->id, [
                    'ownership_type' => 'owner',
                    'start_date' => now()->subMonths(fake()->numberBetween(1, 24)),
                    'is_active' => true,
                ]);
            }

            $charges = Charge::factory()->count(fake()->numberBetween(2, 4))->for($syndic, 'syndic')->for($residence, 'residence')->create();

            foreach ($charges as $charge) {
                SousCharge::factory()->count(fake()->numberBetween(1, 4))->for($charge, 'charge')->create();

                foreach ($coproprietaires as $copro) {
                    $repartition = ChargeCoproprietaire::factory()->for($charge, 'charge')
                        ->for($copro, 'coproprietaire')
                        ->create();

                    if (fake()->boolean(60)) {
                        Paiement::factory()->for($repartition, 'chargeCoproprietaire')
                            ->for($copro, 'coproprietaire')
                            ->for($syndic, 'syndic')
                            ->create();
                    }
                }
            }

            Reclamation::factory()->count(fake()->numberBetween(0, 3))->for($residence, 'residence')->create();

            AnnonceFactory::new()->count(2)->for($syndic, 'syndic')->for($residence, 'residence')->create();
        }

        Annonce::factory()->count(2)->create([
            'syndic_id' => $syndic->id,
            'residence_id' => null,
        ]);
    }
}