<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $typeChambre = $this->faker->randomElement(['simple', 'double', 'suite', 'executive', 'deluxe']);
        $prixBase = $this->faker->randomElement([80, 120, 180, 250, 350]);
        $prixTTC = $prixBase * 1.1; // Ajout de TVA

        return [
            'reference_code' => $this->faker->unique()->bothify('ROOM-?????'),
            'nom' => $typeChambre . ' ' . $this->faker->buildingNumber(),
            'type' => $typeChambre,
            'description' => $this->faker->sentence(10),
            'capacite_personnes' => $typeChambre === 'simple' ? 1 : ($typeChambre === 'double' ? 2 : rand(2, 6)),
            'etage' => $this->faker->numberBetween(1, 10),
            'numero' => $this->faker->buildingNumber(),
            'superficie_m2' => $this->faker->randomElement([20, 25, 35, 50, 80]),
            'etat' => $this->faker->randomElement(['libre', 'occupee', 'en_maintenance', 'reserve']),
            'statut_nettoyage' => $this->faker->randomElement(['a_faire', 'termine']),
            'prix_nuit_HT' => $prixBase,
            'prix_nuit_TTC' => $prixTTC,
            'taxes_applicables' => json_encode(['TVA' => 10]),
            'photos' => json_encode([$this->faker->imageUrl(640, 480, 'rooms')]),
            'amenities' => json_encode($this->faker->randomElements(['wifi', 'climatisation', 'minibar', 'tv', 'sdb', 'balcon', 'vue_mer', 'vue_montagne'], rand(3, 7))),
        ];
    }
}
