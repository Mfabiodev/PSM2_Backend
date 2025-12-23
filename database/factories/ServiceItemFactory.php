<?php

namespace Database\Factories;

use App\Models\ServiceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceItem>
 */
class ServiceItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Restauration', 'Spa', 'Blanchisserie', 'Transferts', 'Petit-déjeuner', 'Room service'];
        $unites = ['forfait', 'heure', 'jour'];
        $nomService = $this->faker->randomElement([
            'Petit-déjeuner', 'Demi-pension', 'Pension complète', 'Spa', 'Massage', 'Service de chambre',
            'Transfert aéroport', 'Blanchisserie', 'Pressing', 'Parking', 'Service de nettoyage'
        ]);

        $prix = $this->faker->randomElement([15, 25, 50, 80, 120, 150]);

        return [
            'nom' => $nomService,
            'description' => $this->faker->sentence(8),
            'unite' => $this->faker->randomElement($unites),
            'prix_unit_HT' => $prix,
            'taxes_applicables' => json_encode(['TVA' => 10]),
            'category' => $this->faker->randomElement($categories),
        ];
    }
}
