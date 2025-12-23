<?php

namespace Database\Seeders;

use App\Models\ConferenceRoom;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConferenceRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ConferenceRoom::factory(5)->create();
    }
}
