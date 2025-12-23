<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir n'importe quel prospect.
     */
    public function viewAny(User $user): bool
    {
        // Tous les rôles peuvent voir les prospects
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut voir un prospect spécifique.
     */
    public function view(User $user, Lead $lead): bool
    {
        // Tous les rôles peuvent voir un prospect spécifique
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut créer un prospect.
     */
    public function create(User $user): bool
    {
        // SuperAdmin, Admin, Réceptionniste et Commercial peuvent créer des prospects
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial');
    }

    /**
     * Déterminer si l'utilisateur peut modifier un prospect.
     */
    public function update(User $user, Lead $lead): bool
    {
        // SuperAdmin, Admin et Commercial peuvent modifier un prospect
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('commercial');
    }

    /**
     * Déterminer si l'utilisateur peut convertir un prospect en client.
     */
    public function convertToClient(User $user, Lead $lead): bool
    {
        // SuperAdmin, Admin et Commercial peuvent convertir un prospect en client
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('commercial');
    }

    /**
     * Déterminer si l'utilisateur peut supprimer un prospect.
     */
    public function delete(User $user, Lead $lead): bool
    {
        // Seuls SuperAdmin et Admin peuvent supprimer un prospect
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut restaurer un prospect.
     */
    public function restore(User $user, Lead $lead): bool
    {
        // Seuls SuperAdmin et Admin peuvent restaurer un prospect
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut supprimer définitivement un prospect.
     */
    public function forceDelete(User $user, Lead $lead): bool
    {
        // Seuls SuperAdmin et Admin peuvent supprimer définitivement un prospect
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }
}
