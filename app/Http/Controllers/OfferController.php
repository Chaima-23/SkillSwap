<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    // Liste publique : recherche, filtres et pagination côté serveur
    public function index(Request $request)
    {
        $offers = Offer::visible()->withRating()->with(['user', 'skill.category'])
            ->when($request->q, fn ($query, $term) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhereHas('skill', fn ($s) => $s->where('name', 'like', "%{$term}%"))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$term}%"))))
            ->when($request->category, fn ($query, $id) => $query->whereHas('skill', fn ($s) => $s->where('category_id', $id)))
            ->when($request->level, fn ($query, $level) => $query->where('level', $level))
            // note moyenne minimale : offres dont la moyenne des avis visibles atteint le seuil
            ->when($request->rating, fn ($query, $min) => $query->whereIn('offers.id', Booking::query()
                ->join('reviews', 'reviews.booking_id', '=', 'bookings.id')
                ->where('reviews.is_visible', true)
                ->groupBy('bookings.offer_id')
                ->havingRaw('avg(reviews.rating) >= '.(float) $min)   // (float) : valeur numérique sûre, sans liaison texte
                ->select('bookings.offer_id')))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('public.offers', compact('offers', 'categories'));
    }

    public function show(Offer $offer)
    {
        abort_unless($offer->is_visible, 404);

        $offer->load(['user', 'skill.category']);
        $offer->loadCount(['reviews' => fn ($q) => $q->where('reviews.is_visible', true)]);
        $offer->loadAvg(['reviews' => fn ($q) => $q->where('reviews.is_visible', true)], 'rating');

        $reviews = $offer->reviews()->where('reviews.is_visible', true)
            ->with('booking.learner')->latest('reviews.created_at')->get();

        $user = auth()->user();
        $canBook = $user && $user->hasRole('student') && $user->id !== $offer->user_id;

        return view('public.offer-details', compact('offer', 'reviews', 'canBook'));
    }
}
