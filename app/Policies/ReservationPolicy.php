<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir n'importe quelle réservation.
     */
    public function viewAny(User $user): bool
    {
        // Tous les rôles peuvent voir les réservations
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut voir une réservation spécifique.
     */
    public function view(User $user, Reservation $reservation): bool
    {
        // Tous les rôles peuvent voir une réservation spécifique
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial')
            || $user->hasRole('comptable');
    }

    /**
     * Déterminer si l'utilisateur peut créer une réservation.
     */
    public function create(User $user): bool
    {
        // Seuls les rôles Admin, Réceptionniste et Commercial peuvent créer des réservations
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('commercial');
    }

    /**
     * Déterminer si l'utilisateur peut modifier une réservation.
     */
    public function update(User $user, Reservation $reservation): bool
    {
        // SuperAdmin et Admin peuvent toujours modifier
        if ($user->hasRole('superadmin') || $user->hasRole('admin')) {
            return true;
        }

        // Réceptionniste et Commercial peuvent modifier sauf si la réservation est verrouillée (après check-out complet et paiement)
        if ($user->hasRole('receptionist') || $user->hasRole('commercial')) {
            // Vérifier si la réservation est verrouillée
            return $reservation->status !== 'checked_out' || $reservation->getRemainingBalance() > 0;
        }

        return false;
    }

    /**
     * Déterminer si l'utilisateur peut supprimer une réservation.
     */
    public function delete(User $user, Reservation $reservation): bool
    {
        // Seulement SuperAdmin et Admin peuvent supprimer une réservation
        return $user->hasRole('superadmin') || $user->hasRole('admin');
    }

    /**
     * Déterminer si l'utilisateur peut annuler une réservation.
     */
    public function cancel(User $user, Reservation $reservation): bool
    {
        // SuperAdmin, Admin et Réceptionniste peuvent annuler
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist');
    }

    /**
     * Déterminer si l'utilisateur peut faire un check-in d'une réservation.
     */
    public function checkIn(User $user, Reservation $reservation): bool
    {
        // Seulement SuperAdmin, Admin et Réceptionniste peuvent effectuer un check-in
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist');
    }

    /**
     * Déterminer si l'utilisateur peut faire un check-out d'une réservation.
     */
    public function checkOut(User $user, Reservation $reservation): bool
    {
        // Seulement SuperAdmin, Admin et Réceptionniste peuvent effectuer un check-out
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist');
    }

    /**
     * Déterminer si l'utilisateur peut réouvrir une réservation (action très limitée).
     */
    public function reopen(User $user, Reservation $reservation): bool
    {
        // Seulement SuperAdmin peut réouvrir une réservation
        if (!$user->hasRole('superadmin')) {
            return false;
        }

        // Peut réouvrir pendant une période limitée (ex: 7 jours) après le check-out
        $daysAfterCheckOut = $reservation->updated_at->diffInDays(now());
        $maxDaysToReopen = config('app.max_days_to_reopen_reservation', 7); // Valeur configurable

        return $reservation->status === 'checked_out' && $daysAfterCheckOut <= $maxDaysToReopen;
    }

    /**
     * Déterminer si l'utilisateur peut enregistrer un paiement pour une réservation.
     */
    public function payment(User $user, Reservation $reservation): bool
    {
        // SuperAdmin, Admin, Réceptionniste et Comptable peuvent enregistrer un paiement
        return $user->hasRole('superadmin')
            || $user->hasRole('admin')
            || $user->hasRole('receptionist')
            || $user->hasRole('comptable');
    }
}
