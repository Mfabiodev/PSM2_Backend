<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Room;
use App\Models\ConferenceRoom;
use App\Models\ServiceItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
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

        $clients = Client::all();
        $leads = Lead::all();
        $rooms = Room::all();
        $confRooms = ConferenceRoom::all();
        $services = ServiceItem::all();
        $users = User::all();

        // Ne pas créer de nouvelles données si les relations n'existent pas
        // On suppose que les données de base sont déjà présentes
        if($clients->isEmpty() || $rooms->isEmpty()) {
            // Si les données de base ne sont pas présentes, on quitte
            return;
        }

        Reservation::factory(20)->create()->each(function ($reservation) use ($clients, $leads, $rooms, $confRooms, $services, $users) {
            // Déterminer aléatoirement si c'est un client ou un lead
            $isClient = fake()->boolean(80); // 80% de chances que ce soit un client

            $reservation->update([
                'client_id' => $isClient ? $clients->random()->id : null,
                'lead_id' => !$isClient && !$leads->isEmpty() ? $leads->random()->id : null,
                'created_by' => $users->random()->id,
            ]);

            // Ajouter des détails de chambre
            $selectedRooms = $rooms->random(rand(1, 3));
            $detailsRooms = [];

            foreach ($selectedRooms as $room) {
                $detailsRooms[] = [
                    'id' => $room->id,
                    'nom' => $room->nom,
                    'prix_nuit' => $room->prix_nuit_TTC,
                    'nombre_nuits' => rand(1, 5)
                ];
            }

            $reservation->update([
                'details_rooms' => json_encode($detailsRooms)
            ]);
        });
    }
}
