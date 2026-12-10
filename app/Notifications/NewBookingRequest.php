<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Prévient l'enseignant qu'un étudiant a réservé une séance sur son offre
class NewBookingRequest extends Notification
{
    public function __construct(public Booking $booking) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $b = $this->booking->loadMissing('offer', 'learner');

        $mail = (new MailMessage)
            ->subject("Nouvelle demande : {$b->offer->title}")
            ->greeting("Bonjour {$notifiable->name},")
            ->line("{$b->learner->name} souhaite réserver votre séance « {$b->offer->title} » le {$b->scheduled_at->format('d/m/Y à H:i')}.")
            ->line($b->mode === 'online'
                ? 'Mode choisi : en ligne. Pensez à envoyer votre lien Zoom en acceptant.'
                : 'Mode choisi : sur le campus (bibliothèque).')
            ->line('En acceptant, joignez le PDF de révision.');

        if ($b->message) {
            $mail->line("Message : « {$b->message} »");
        }

        return $mail->action('Voir la demande', route('student.sessions'));
    }
}
