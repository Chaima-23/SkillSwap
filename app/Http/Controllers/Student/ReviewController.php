<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Booking;
use Illuminate\Routing\Attributes\Controllers\Authorize;

class ReviewController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('student.reviews', [
            'received' => $user->receivedReviews()->where('is_visible', true)->with('booking.learner', 'booking.offer')->latest()->get(),
            'left' => $user->bookings()->whereHas('review')->with(['offer', 'review'])->get(),
            'toReview' => $user->bookings()->where('status', 'completed')->whereDoesntHave('review')->with('offer.user')->get(),
        ]);
    }

    #[Authorize('review', 'booking')]
    public function store(StoreReviewRequest $request, Booking $booking)
    {
        $booking->review()->create($request->validated());

        return back()->with('success', 'Merci pour votre avis !');
    }
}
