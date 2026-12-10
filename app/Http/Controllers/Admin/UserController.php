<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::role('student')
            ->with('roles')
            ->withCount('offers')
            ->when($request->q, fn ($query, $term) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        abort_if($user->is(auth()->user()) || $user->hasRole('admin'), 403);

        $user->update([
            'status' => $user->isActive() ? 'suspended' : 'active',
        ]);

        return back()->with(
            'success',
            $user->isActive() ? 'Utilisateur réactivé.' : 'Utilisateur suspendu.'
        );
    }

    public function updateRole(Request $request, User $user)
    {
        abort_if(
            $user->is($request->user()) || $user->hasRole('admin'),
            403
        );

        $data = $request->validate([
            'role' => ['required', 'in:student,moderator'],
        ]);

        if ($data['role'] === 'moderator') {
            $user->syncRoles(['student', 'moderator']);
        } else {
            $user->syncRoles(['student']);
        }

        return back()->with(
            'success',
            'Le rôle de l’utilisateur a été mis à jour.'
        );
    }
}
