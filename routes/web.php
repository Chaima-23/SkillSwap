<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;

// ---------- Pages publiques (visiteurs)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/offres', [OfferController::class, 'index'])->name('offers.index');
Route::get('/offres/{offer}', [OfferController::class, 'show'])->name('offers.show');

// La connexion, l'inscription et la déconnexion (/login, /register, /logout) sont fournies par Fortify.
// Après la connexion, chacun est redirigé selon son rôle.
Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

// ---------- Espace étudiant
Route::middleware(['auth', 'active', 'role:student'])
    ->prefix('etudiant')
    ->name('student.')
    ->group(function () {
        Route::get('/tableau-de-bord', [Student\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [Student\ProfileController::class, 'edit'])->name('profile');
        Route::put('/profil', [Student\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profil/competences', [Student\ProfileController::class, 'storeSkill'])->name('skills.store');
        Route::delete('/profil/competences/{skill}', [Student\ProfileController::class, 'destroySkill'])->name('skills.destroy');

        Route::get('/offres', [Student\OfferController::class, 'index'])->name('offers');
        Route::post('/offres', [Student\OfferController::class, 'store'])->name('offers.store');
        Route::put('/offres/{offer}', [Student\OfferController::class, 'update'])->name('offers.update');
        Route::delete('/offres/{offer}', [Student\OfferController::class, 'destroy'])->name('offers.destroy');

        Route::get('/seances', [Student\BookingController::class, 'index'])->name('sessions');
        Route::get('/reserver', [Student\BookingController::class, 'create'])->name('booking');
        Route::post('/seances', [Student\BookingController::class, 'store'])->name('bookings.store');
        Route::post('/seances/{booking}/accepter', [Student\BookingController::class, 'accept'])->name('bookings.accept');
        Route::get('/seances/{booking}/document', [Student\BookingController::class, 'document'])->name('bookings.document');
        Route::post('/seances/{booking}/refuser', [Student\BookingController::class, 'refuse'])->name('bookings.refuse');
        Route::post('/seances/{booking}/confirmer', [Student\BookingController::class, 'complete'])->name('bookings.complete');
        Route::post('/seances/{booking}/annuler', [Student\BookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/credits', [Student\CreditController::class, 'index'])->name('credits');

        Route::get('/avis', [Student\ReviewController::class, 'index'])->name('reviews');
        Route::post('/seances/{booking}/avis', [Student\ReviewController::class, 'store'])->name('reviews.store');

        Route::get('/signalements', [Student\ReportController::class, 'index'])->name('reports');
        Route::post('/signalements', [Student\ReportController::class, 'store'])->name('reports.store');
    });
// ---------- Espace admin
Route::middleware(['auth', 'active'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')->name('dashboard');

        Route::middleware('permission:user.manage')->group(function () {
            Route::get('/utilisateurs', [Admin\UserController::class, 'index'])->name('users');
            Route::patch('/utilisateurs/{user}/statut', [Admin\UserController::class, 'toggleStatus'])->name('users.status');
        });

        Route::middleware('permission:moderation.manage')->group(function () {
            Route::get('/moderation', [Admin\ModerationController::class, 'index'])->name('moderation');
            Route::patch('/moderation/offres/{offer}', [Admin\ModerationController::class, 'toggleOffer'])->name('moderation.offers.toggle');
            Route::delete('/moderation/offres/{offer}', [Admin\ModerationController::class, 'destroyOffer'])->name('moderation.offers.destroy');
            Route::patch('/moderation/avis/{review}', [Admin\ModerationController::class, 'toggleReview'])->name('moderation.reviews.toggle');
            Route::delete('/moderation/avis/{review}', [Admin\ModerationController::class, 'destroyReview'])->name('moderation.reviews.destroy');
        });

        Route::middleware('permission:report.handle')->group(function () {
            Route::get('/signalements', [Admin\ReportController::class, 'index'])->name('reports');
            Route::post('/signalements/{report}/{action}', [Admin\ReportController::class, 'handle'])
                ->whereIn('action', ['ignore', 'hide', 'suspend'])->name('reports.handle');
        });

        Route::middleware('permission:category.manage')->group(function () {
            Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories');
            Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
            Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
            Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
        });

        Route::middleware('permission:role.manage')->group(function () {
            Route::patch('/utilisateurs/{user}/role', [Admin\UserController::class, 'updateRole'])
                ->name('users.role');
        });

        Route::middleware('permission:role.manage')->group(function () {
            Route::get('/roles', [Admin\RoleController::class, 'index'])
                ->name('roles.index');
});
    });