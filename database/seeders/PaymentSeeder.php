<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // S'assurer qu'il y a des utilisateurs pour created_by
        if(User::count() === 0) {
            User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
            ]);
        }

        // S'assurer qu'il y a des utilisateurs pour created_by
        if(User::count() === 0) {
            User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
            ]);
        }

        $reservations = Reservation::all();
        $users = User::all();

        // Ne pas créer de nouvelles données si les relations n'existent pas
        // On suppose que les données de base sont déjà présentes
        if($reservations->isEmpty()) {
            // Si les données de base ne sont pas présentes, on quitte
            return;
        }

        // Créer des paiements directement sans utiliser la factory,
        // pour éviter les problèmes de contraintes
        for ($i = 0; $i < 30; $i++) {
            \App\Models\Payment::create([
                'reservation_id' => $reservations->random()->id,
                'montant' => fake()->randomElement([50, 100, 150, 200, 300, 500, 800]),
                'devise' => 'EUR',
                'mode' => fake()->randomElement(['especes', 'cb', 'transfert', 'cheque']),
                'reference_transaction' => fake()->uuid(),
                'date' => fake()->dateTimeBetween('-2 weeks', 'now'),
                'partiel_ou_total' => fake()->randomElement(['partiel', 'total']),
                'commentaire' => fake()->sentence(),
                'created_by' => $users->random()->id,
            ]);
        }
    }
}
