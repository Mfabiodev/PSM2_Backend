<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'telephone' => $this->faker->phoneNumber(),
            'source' => $this->faker->randomElement(['site_web', 'app', 'agence', 'autre']),
            'notes' => $this->faker->sentence(10),
            'statut' => $this->faker->randomElement(['nouveau', 'contacte', 'qualifie']),
            'converted_to_client' => $this->faker->boolean(70), // 70% de chances d'être converti
        ];
    }
}
