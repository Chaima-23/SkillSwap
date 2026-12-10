<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Pagination au format Bootstrap 5 (le template utilise Bootstrap)
        Paginator::useBootstrapFive();

        // L'administrateur passe tous les contrôles d'autorisation (cours, chapitre 5)
        Gate::before(fn (User $user, string $ability) => $user->hasRole('admin') ? true : null);

        // Nombre de signalements à traiter, affiché dans le menu de l'administrateur
        View::composer('partials.sidebar-admin', fn ($view) => $view->with('pendingReports', \App\Models\Report::where('status', 'pending')->count()));

        // Demandes de séance en attente, affichées dans la cloche de l'espace étudiant
        View::composer('layouts.student', function ($view) {
            $user = auth()->user();

            $view->with('pendingRequests', $user
                ? $user->receivedBookings()->where('status', 'pending')->with(['offer', 'learner'])->latest()->take(5)->get()
                : collect());
        });
    }
}
