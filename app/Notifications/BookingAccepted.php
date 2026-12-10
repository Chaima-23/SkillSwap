<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Confirmation de réservation envoyée à l'apprenant : PDF de révision (toujours) + lien Zoom (si en ligne)
class BookingAccepted extends Notification
{
    public function __construct(public Booking $booking) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $b = $this->booking->loadMissing('offer.user');
        $o = $b->offer;

        $mail = (new MailMessage)
            ->subject("Réservation confirmée : {$o->title}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("{$o->user->name} a accepté votre séance du {$b->scheduled_at->format('d/m/Y à H:i')}.");

        if ($b->mode === 'online') {
            $mail->line('Rejoignez la séance en ligne :')->action('Ouvrir Zoom', $b->zoom_link);
        } else {
            $mail->line('Rendez-vous sur le campus : bibliothèque.');
        }

        if ($b->document_path) {
            $mail->line("Votre support de révision est joint à ce message : {$b->document_title}.")
                ->attachFromStorage($b->document_path, $b->document_title ?: 'revision.pdf', ['mime' => 'application/pdf']);
        }

        return $mail;
    }
}
