<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Offer;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // [titre de l'offre, email de l'apprenant, statut, décalage en jours]
        $bookings = [
            ['Montage vidéo pour débutants', 'yassine@skillswap.tn', 'pending', 3],
            ['Montage vidéo pour débutants', 'nour@skillswap.tn', 'accepted', 5],
            ['Algorithmique en Python', 'sara@skillswap.tn', 'accepted', 4],
            ['Montage vidéo pour débutants', 'rami@skillswap.tn', 'completed', -1],
            ['Conversation en anglais', 'sara@skillswap.tn', 'completed', -2],
            ['Initiation à la guitare', 'omar@skillswap.tn', 'cancelled', -2],
        ];

        foreach ($bookings as [$title, $email, $status, $days]) {
            $offer = Offer::where('title', $title)->first();
            $learner = User::where('email', $email)->first();

            $booking = Booking::create([
                'offer_id' => $offer->id,
                'learner_id' => $learner->id,
                'scheduled_at' => now()->addDays($days)->setTime(14, 0),
                'mode' => 'online',
                'message' => 'Bonjour, je suis disponible à cette date.',
                'status' => $status,
            ]);

            // Une séance terminée transfère les crédits et reçoit un avis
            if ($status === 'completed') {
                $hours = $offer->duration;
                $teacher = $offer->user;

                $learner->decrement('credits', $hours);
                $teacher->increment('credits', $hours);

                Transaction::create(['user_id' => $learner->id, 'booking_id' => $booking->id, 'amount' => -$hours, 'type' => 'spent']);
                Transaction::create(['user_id' => $teacher->id, 'booking_id' => $booking->id, 'amount' => $hours, 'type' => 'earned']);

                Review::create(['booking_id' => $booking->id, 'rating' => 5, 'comment' => 'Séance claire et très utile.']);
            }
        }
    }
}