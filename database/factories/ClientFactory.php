<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $typeClient = $this->faker->randomElement(['particulier', 'entreprise']);

        return [
            'code_client' => $this->faker->unique()->bothify('CLI-?????'),
            'nom' => $typeClient === 'particulier' ? $this->faker->lastName() : $this->faker->company(),
            'prenom' => $typeClient === 'particulier' ? $this->faker->firstName() : '',
            'type_client' => $typeClient,
            'email' => $this->faker->unique()->safeEmail(),
            'telephone' => $this->faker->phoneNumber(),
            'adresse' => $this->faker->address(),
            'documents' => json_encode([$this->faker->imageUrl(400, 300, 'business', false, 'id')]),
            'facturation_adresse' => $this->faker->address(),
        ];
    }
}
