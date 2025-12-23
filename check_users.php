<?php

require_once 'vendor/autoload.php';

// Charger l'environnement
$app = require_once 'bootstrap/app.php';

// Créer un artisan command
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$users = User::all();

echo "Liste des utilisateurs :\n";
foreach ($users as $user) {
    echo 'ID: ' . $user->id . ' | Name: ' . $user->name . ' | Email: ' . $user->email . ' | Role: ' . ($user->role ?? 'N/A') . "\n";
}