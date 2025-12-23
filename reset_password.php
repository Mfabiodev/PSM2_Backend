<?php

require_once 'vendor/autoload.php';

// Charger l'environnement
$app = require_once 'bootstrap/app.php';

// Créer un artisan command
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Trouver l'utilisateur
$user = User::where('email', 'superadmin@psmv2.com')->first();

if ($user) {
    $user->password = Hash::make('password');
    $user->save();
    echo "Mot de passe réinitialisé avec succès pour superadmin@psmv2.com\n";
    echo "Nouveau mot de passe : password\n";
} else {
    echo "Utilisateur superadmin@psmv2.com non trouvé\n";
}