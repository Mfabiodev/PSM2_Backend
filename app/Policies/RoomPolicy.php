<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir n'importe quelle chambre.
     */
    public function viewAny(User $user): bool
    {
        // Tous les rôles peuvent voir les chambres
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut voir une chambre spécifique.
     */
    public function view(User $user, Room $room): bool
    {
        // Tous les rôles peuvent voir une chambre spécifique
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut créer une chambre.
     */
    public function create(User $user): bool
    {
        // Seuls SuperAdmin et Admin peuvent créer des chambres
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut modifier une chambre.
     */
    public function update(User $user, Room $room): bool
    {
        // Seuls SuperAdmin et Admin peuvent modifier des chambres
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut supprimer une chambre.
     */
    public function delete(User $user, Room $room): bool
    {
        // Seuls SuperAdmin et Admin peuvent supprimer des chambres
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut restaurer une chambre.
     */
    public function restore(User $user, Room $room): bool
    {
        // Seuls SuperAdmin et Admin peuvent restaurer des chambres
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut supprimer définitivement une chambre.
     */
    public function forceDelete(User $user, Room $room): bool
    {
        // Seuls SuperAdmin et Admin peuvent supprimer définitivement des chambres
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }
}
