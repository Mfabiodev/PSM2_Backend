<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Lead;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\ConferenceRoom;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Pour éviter les problèmes de clés étrangères, nous créons d'abord une référence,
        // puis nous laisserons la factory résoudre les relations dans le seeder
        $dateDebut = $this->faker->dateTimeBetween('+1 week', '+1 month');
        $dateFin = (clone $dateDebut)->modify('+'.rand(1, 5).' days');

        // Calculons un prix approximatif
        $prixChambre = rand(80, 350);
        $nbNuits = ($dateFin->getTimestamp() - $dateDebut->getTimestamp()) / 86400;
        $totalHT = $prixChambre * $nbNuits;
        $totalTVA = $totalHT * 0.1;
        $totalTTC = $totalHT + $totalTVA;

        return [
            'reference' => $this->faker->unique()->bothify('RES-?????'),
            'client_id' => null, // Seront assignés dans le seeder pour gérer les relations
            'lead_id' => null, // Seront assignés dans le seeder pour gérer les relations
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled']),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'details_rooms' => null, // Seront assignés dans le seeder
            'details_conference_rooms' => null, // Seront assignés dans le seeder
            'details_services' => null, // Seront assignés dans le seeder
            'payments' => null, // Seront assignés dans le seeder
            'total_remise' => 0,
            'total_tva' => $totalTVA,
            'total_HT' => $totalHT,
            'total_TTC' => $totalTTC,
            'created_by' => null, // Seront assignés dans le seeder
            'identite_client' => null,
        ];
    }
}
