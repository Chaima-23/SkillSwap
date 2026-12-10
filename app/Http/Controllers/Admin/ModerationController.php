<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Review;

class ModerationController extends Controller
{
    public function index()
    {
        return view('admin.moderation', [
            'offers' => Offer::with(['user', 'skill.category'])->latest()->take(50)->get(),
            'reviews' => Review::with(['booking.learner', 'booking.offer'])->latest()->take(50)->get(),
        ]);
    }

    // Masquer ou ré-afficher une offre
    public function toggleOffer(Offer $offer)
    {
        $offer->update(['is_visible' => ! $offer->is_visible]);

        return back()->with('success', $offer->is_visible ? 'Offre de nouveau visible.' : 'Offre masquée.');
    }

    public function destroyOffer(Offer $offer)
    {
        $offer->delete();

        return back()->with('success', 'Offre supprimée.');
    }

    public function toggleReview(Review $review)
    {
        $review->update(['is_visible' => ! $review->is_visible]);

        return back()->with('success', $review->is_visible ? 'Avis de nouveau visible.' : 'Avis masqué.');
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Avis supprimé.');
    }
}
