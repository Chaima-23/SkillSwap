<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Report;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'users' => User::role('student')->count(),
            'offers' => Offer::visible()->count(),
            'bookings' => Booking::count(),
            'pending' => Report::where('status', 'pending')->count(),
        ];

        // Inscriptions sur les 6 derniers mois
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
        $registrations = User::role('student')->where('created_at', '>=', $months->first())->get()->groupBy(fn ($u) => $u->created_at->format('Y-m'));

        $charts = [
            'registrations' => [
                'labels' => $months->map(fn ($m) => ucfirst($m->isoFormat('MMM')))->all(),
                'data' => $months->map(fn ($m) => $registrations->get($m->format('Y-m'), collect())->count())->all(),
            ],
            'statuses' => [
                'labels' => ['Terminées', 'Acceptées', 'En attente', 'Refusées', 'Annulées'],
                'data' => collect(['completed', 'accepted', 'pending', 'refused', 'cancelled'])
                    ->map(fn ($status) => Booking::where('status', $status)->count())->all(),
            ],
        ];

        $categories = Category::withCount(['offers' => fn ($q) => $q->where('offers.is_visible', true)])->orderBy('name')->get();
        $charts['categories'] = [
            'labels' => $categories->pluck('name')->all(),
            'data' => $categories->pluck('offers_count')->all(),
            'colors' => $categories->pluck('color')->all(),
        ];

        return view('admin.dashboard', [
            'kpis' => $kpis,
            'charts' => $charts,
            'latestUsers' => User::role('student')->latest()->take(5)->get(),
            'latestOffers' => Offer::with('user')->latest()->take(5)->get(),
            'latestReports' => Report::with('reporter')->latest()->take(4)->get(),
        ]);
    }
}
