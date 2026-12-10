<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Review;
use App\Models\Skill;
use App\Models\User;
use App\Models\Transaction;

class HomeController extends Controller
{
    public function index()
    {
        $offers = Offer::visible()->withRating()->with(['user', 'skill.category'])->latest()->take(3)->get();

        $categories = Category::withCount(['offers' => fn ($query) => $query->where('offers.is_visible', true)])
            ->orderBy('name')->get();

        $stats = [
            'students' => User::role('student')->count(),
            'skills' => Skill::count(),
            'hours' => (int) Booking::where('status', 'completed')
                ->join('offers', 'offers.id', '=', 'bookings.offer_id')->sum('offers.duration'),
            'rating' => round((float) Review::where('is_visible', true)->avg('rating'), 1),
        ];

        $testimonials = [
            ['name' => 'Mariem S.', 'role' => 'Génie logiciel', 'init' => 'MS', 'text' => 'J\'ai appris le montage vidéo en échange de mes cours d\'algo. Zéro dinar dépensé, deux projets terminés.'],
            ['name' => 'Aymen L.', 'role' => 'Licence en gestion', 'init' => 'AL', 'text' => 'Les crédits rendent l\'échange équitable. Chacun donne du temps, personne ne se sent redevable.'],
            ['name' => 'Salma R.', 'role' => 'Design', 'init' => 'SR', 'text' => 'En trois semaines j\'ai pratiqué mon anglais avec des étudiants motivés. Les avis rassurent vraiment.'],
        ];

        $spotlight = Offer::visible()->with(['user', 'skill'])
            ->inRandomOrder()->limit(12)->get()->unique('user_id')->take(2)->values();

        $stats['reviews'] = Review::where('is_visible', true)->count();
        $stats['lastCredit'] = (int) (Transaction::where('type', 'earned')->latest('id')->value('amount') ?: 1);

        return view('public.home', compact('offers', 'categories', 'stats', 'testimonials', 'spotlight'));
    }
}
