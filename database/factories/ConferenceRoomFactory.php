<?php

namespace Database\Factories;

use App\Models\ConferenceRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ConferenceRoom>
 */
class ConferenceRoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nom = $this->faker->company() . ' Conference Room';
        $capacite = $this->faker->numberBetween(10, 200);
        $tarifHoraire = $this->faker->randomElement([25, 50, 75, 100, 150]);
        $tarifJournalier = $tarifHoraire * 8 * 0.8; // Remise pour réservation journalière

        return [
            'reference_code' => $this->faker->unique()->bothify('CONF-?????'),
            'nom' => $nom,
            'capacite_personnes' => $capacite,
            'equipements' => json_encode($this->faker->randomElements(['projecteur', 'tableau blanc', 'paperboard', 'micro', 'son', 'video', 'connexion internet', 'teleconference'], rand(4, 8))),
            'surface_m2' => $this->faker->randomElement([30, 50, 80, 120, 200]),
            'etat' => $this->faker->randomElement(['libre', 'occupee', 'en_maintenance']),
            'tarif_par_heure_HT' => $tarifHoraire,
            'tarif_par_jour_HT' => $tarifJournalier,
            'taxes_applicables' => json_encode(['TVA' => 10]),
            'photos' => json_encode([$this->faker->imageUrl(640, 480, 'business')]),
        ];
    }
}
