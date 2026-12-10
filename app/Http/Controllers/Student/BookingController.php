<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcceptBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\DB;
use App\Notifications\BookingAccepted;
use App\Notifications\NewBookingRequest;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    // Mes séances : "Je donne" (demandes reçues) et "J'apprends" (mes réservations)
    public function index()
    {
        $user = auth()->user();

        return view('student.sessions', [
            'given' => $user->receivedBookings()->with(['offer', 'learner', 'review'])->latest('scheduled_at')->get(),
            'learned' => $user->bookings()->with(['offer.user', 'review'])->latest('scheduled_at')->get(),
        ]);
    }

    public function create(Request $request)
    {
        $offers = Offer::visible()->where('user_id', '!=', auth()->id())->with('user')->orderBy('title')->get();

        return view('student.booking', ['offers' => $offers, 'selected' => $request->query('offer')]);
    }

    public function store(StoreBookingRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        $offer = Offer::visible()->findOrFail($data['offer_id']);

        if ($offer->user_id === $user->id) {
            return back()->withInput()->with('error', 'Vous ne pouvez pas réserver votre propre offre.');
        }

        // Règle métier : réservation impossible si le solde est insuffisant
        if ($user->credits < $offer->duration) {
            return back()->withInput()->with('error', 'Solde insuffisant : enseignez une compétence pour gagner des crédits.');
        }

        $alreadyBooked = $user->bookings()->where('offer_id', $offer->id)->whereIn('status', ['pending', 'accepted'])->exists();
        if ($alreadyBooked) {
            return back()->withInput()->with('error', 'Vous avez déjà une séance en cours pour cette offre.');
        }

        $booking = Booking::create([
            'offer_id' => $offer->id,
            'learner_id' => $user->id,
            'scheduled_at' => $data['date'].' '.$data['time'],
            'mode' => $data['mode'],
            'message' => $data['message'] ?? null,
            'status' => 'pending',
        ]);

        // L'enseignant est prévenu qu'une demande vient d'arriver sur son offre
        $offer->user->notify(new NewBookingRequest($booking));

        return to_route('student.sessions')->with('success', 'Demande envoyée. L\'enseignant va vous répondre.');
    }

    // L'enseignant accepte : il joint le PDF de révision (toujours) et le lien Zoom (si séance en ligne).
    // L'apprenant reçoit le tout avec la confirmation de réservation.
    #[Authorize('accept', 'booking')]
    public function accept(AcceptBookingRequest $request, Booking $booking)
    {
        $file = $request->file('document');

        $booking->update([
            'status' => 'accepted',
            'zoom_link' => $booking->mode === 'online' ? $request->validated('zoom_link') : null,
            'document_title' => $file->getClientOriginalName(),
            'document_path' => $file->store("bookings/{$booking->id}"),   // disque "local" = privé
        ]);

        $booking->learner->notify(new BookingAccepted($booking));

        return back()->with('success', 'Demande acceptée : la confirmation a été envoyée à l\'apprenant.');
    }

    // Téléchargement du PDF de révision (enseignant ou apprenant de la séance)
    public function document(Booking $booking)
    {
        $user = auth()->user();

        abort_unless(
            $booking->document_path
                && in_array($booking->status, ['accepted', 'completed'], true)
                && ($user->id === $booking->learner_id || $user->id === $booking->offer->user_id),
            403
        );

        return Storage::download($booking->document_path, $booking->document_title ?: 'revision.pdf');
    }

    #[Authorize('refuse', 'booking')]
    public function refuse(Booking $booking)
    {
        $booking->update(['status' => 'refused']);

        return back()->with('success', 'Demande refusée.');
    }

    #[Authorize('cancel', 'booking')]
    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Séance annulée.');
    }

    // L'enseignant confirme la séance : transfert automatique des crédits
    #[Authorize('complete', 'booking')]
    public function complete(Booking $booking)
    {
        $hours = $booking->offer->duration;
        $learner = $booking->learner;
        $teacher = $booking->offer->user;

        if ($learner->credits < $hours) {
            return back()->with('error', 'L\'apprenant n\'a plus assez de crédits pour cette séance.');
        }

        // Tout ou rien : si une étape échoue, aucun crédit ne bouge
        DB::transaction(function () use ($booking, $hours, $learner, $teacher) {
            $learner->decrement('credits', $hours);
            $teacher->increment('credits', $hours);

            $booking->transactions()->createMany([
                ['user_id' => $learner->id, 'amount' => -$hours, 'type' => 'spent'],
                ['user_id' => $teacher->id, 'amount' => $hours, 'type' => 'earned'],
            ]);

            $booking->update(['status' => 'completed']);
        });

        return back()->with('success', "Séance confirmée : +{$hours} crédit(s) pour vous.");
    }
}
