<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reservation_id' => null, // Seront assignés dans le seeder
            'montant' => $this->faker->randomElement([50, 100, 150, 200, 300, 500, 800]),
            'devise' => 'EUR',
            'mode' => $this->faker->randomElement(['especes', 'cb', 'transfert', 'cheque']),
            'reference_transaction' => $this->faker->unique()->uuid(),
            'date' => $this->faker->dateTimeBetween('-2 weeks', 'now'),
            'partiel_ou_total' => $this->faker->randomElement(['partiel', 'total']),
            'commentaire' => $this->faker->sentence(),
            'created_by' => null, // Seront assignés dans le seeder
        ];
    }
}
