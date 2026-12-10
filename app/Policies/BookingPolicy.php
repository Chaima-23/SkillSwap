<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    private function isTeacher(User $user, Booking $booking): bool
    {
        return $user->id === $booking->offer->user_id;
    }

    // L'enseignant répond à une demande en attente
    public function accept(User $user, Booking $booking): bool
    {
        return $this->isTeacher($user, $booking) && $booking->status === 'pending';
    }

    public function refuse(User $user, Booking $booking): bool
    {
        return $this->isTeacher($user, $booking) && $booking->status === 'pending';
    }

    // L'enseignant confirme que la séance acceptée a eu lieu
    public function complete(User $user, Booking $booking): bool
    {
        return $this->isTeacher($user, $booking) && $booking->status === 'accepted';
    }

    // Chacun des deux peut annuler avant la fin
    public function cancel(User $user, Booking $booking): bool
    {
        return ($this->isTeacher($user, $booking) || $user->id === $booking->learner_id)
            && in_array($booking->status, ['pending', 'accepted'], true);
    }

    // Seul l'apprenant note une séance terminée, une seule fois
    public function review(User $user, Booking $booking): bool
    {
        return $user->id === $booking->learner_id
            && $booking->status === 'completed'
            && ! $booking->review()->exists();
    }
}
