<?php

namespace App\Http\Controllers;

// Après la connexion : chacun est renvoyé vers son espace (interface de connexion unique)
class DashboardController extends Controller
{
    public function __invoke()
    {
        return to_route(auth()->user()->hasRole('admin') ? 'admin.dashboard' : 'student.dashboard');
    }
}
