<?php

namespace Database\Seeders;

use App\Models\Audit;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuditSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pour les audits, nous allons en créer quelques-uns pour simuler des actions
        $users = User::all();

        if($users->isEmpty()) {
            $this->call(DatabaseSeeder::class);
            $users = User::all();
        }

        $actions = ['create', 'update', 'delete'];
        $entities = ['Room', 'Client', 'Reservation', 'Payment'];

        for ($i = 0; $i < 50; $i++) {
            $entityType = fake()->randomElement($entities);

            Audit::create([
                'entity_type' => $entityType,
                'entity_id' => rand(1, 20), // ID d'entité factice
                'action' => fake()->randomElement($actions),
                'ancien_valeur' => fake()->boolean(50) ? json_encode(['champ' => 'valeur_precedente']) : null,
                'nouvelle_valeur' => json_encode(['champ' => 'nouvelle_valeur']),
                'user_id' => $users->random()->id,
                'timestamp' => fake()->dateTimeBetween('-1 month', 'now')
            ]);
        }
    }
}
