<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir n'importe quel client.
     */
    public function viewAny(User $user): bool
    {
        // Tous les rôles peuvent voir les clients
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut voir un client spécifique.
     */
    public function view(User $user, Client $client): bool
    {
        // Tous les rôles peuvent voir un client spécifique
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut créer un client.
     */
    public function create(User $user): bool
    {
        // SuperAdmin, Admin, Réceptionniste et Commercial peuvent créer des clients
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial');
    }

    /**
     * Déterminer si l'utilisateur peut modifier un client.
     */
    public function update(User $user, Client $client): bool
    {
        // SuperAdmin, Admin et Commercial peuvent modifier un client
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('commercial');
    }

    /**
     * Déterminer si l'utilisateur peut supprimer un client.
     */
    public function delete(User $user, Client $client): bool
    {
        // Seuls SuperAdmin et Admin peuvent supprimer un client
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut restaurer un client.
     */
    public function restore(User $user, Client $client): bool
    {
        // Seuls SuperAdmin et Admin peuvent restaurer un client
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut supprimer définitivement un client.
     */
    public function forceDelete(User $user, Client $client): bool
    {
        // Seuls SuperAdmin et Admin peuvent supprimer définitivement un client
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }
}
