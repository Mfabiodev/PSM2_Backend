<?php

require_once 'vendor/autoload.php';

// Charger l'environnement
$app = require_once 'bootstrap/app.php';

// Créer un artisan command
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

// Trouver l'utilisateur SuperAdmin
$user = User::where('email', 'superadmin@psmv2.com')->first();

if ($user) {
    // S'assurer que le rôle SuperAdmin existe
    $superAdminRole = Role::where('name', 'SuperAdmin')->first();
    
    if ($superAdminRole) {
        // Assigner le rôle à l'utilisateur
        $user->assignRole($superAdminRole);
        $user->role = 'SuperAdmin'; // Mettre à jour le champ role dans la table users
        $user->save();
        
        echo "Rôle SuperAdmin assigné avec succès à l'utilisateur: " . $user->name . "\n";
    } else {
        echo "Le rôle SuperAdmin n'existe pas\n";
    }
} else {
    echo "Utilisateur superadmin@psmv2.com non trouvé\n";
}

// Vérifier les rôles de l'utilisateur
$user = User::where('email', 'superadmin@psmv2.com')->first();
if ($user) {
    echo "Rôles de l'utilisateur " . $user->name . ":\n";
    $roles = $user->getRoleNames();
    foreach ($roles as $role) {
        echo "- " . $role . "\n";
    }
}