<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $kpis = [
            'upcoming' => $user->bookings()->where('status', 'accepted')->count()
                + $user->receivedBookings()->where('status', 'accepted')->count(),
            'pending' => $user->receivedBookings()->where('status', 'pending')->count(),
            'taught' => $user->taughtSkills()->count(),
            'learned' => $user->bookings()->where('status', 'completed')->count(),
        ];

        // Heures échangées sur les 7 derniers jours (séances terminées)
        $completed = $user->bookings()->where('status', 'completed')->with('offer')->get()
            ->merge($user->receivedBookings()->where('status', 'completed')->with('offer')->get());

        $week = collect(range(6, 0))->map(function ($daysAgo) use ($completed) {
            $day = now()->subDays($daysAgo);

            return [
                'label' => mb_strtoupper(mb_substr($day->isoFormat('dd'), 0, 1)),
                'hours' => $completed->filter(fn ($b) => $b->scheduled_at->isSameDay($day))->sum(fn ($b) => $b->offer->duration),
            ];
        });

        // Activité récente : mouvements de crédits et demandes reçues
        $labels = ['welcome' => 'Crédits de bienvenue', 'earned' => 'Crédit gagné', 'spent' => 'Crédit dépensé'];

        $activity = $user->transactions()->with('booking.offer')->latest()->take(4)->get()
            ->map(fn ($t) => ['icon' => 'bi-coin', 'at' => $t->created_at,
                'text' => ($t->amount > 0 ? '+' : '').$t->amount.' h : '.$labels[$t->type].($t->booking ? ' ('.$t->booking->offer->title.')' : '')])
            ->toBase()
            ->merge($user->receivedBookings()->with(['offer', 'learner'])->latest()->take(4)->get()
                ->map(fn ($b) => ['icon' => 'bi-inbox', 'at' => $b->created_at, 'text' => 'Demande de '.$b->learner->name.' : '.$b->offer->title]))
            ->sortByDesc('at')->take(5);

        $nextBookings = $user->bookings()->with(['offer.user'])->whereIn('status', ['pending', 'accepted'])->get()
            ->merge($user->receivedBookings()->with(['offer.user', 'learner'])->whereIn('status', ['pending', 'accepted'])->get())
            ->sortBy('scheduled_at')->take(5);

        return view('student.dashboard', compact('kpis', 'week', 'activity', 'nextBookings'));
    }
}
