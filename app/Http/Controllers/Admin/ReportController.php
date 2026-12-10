<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::with('reporter')
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports', compact('reports'));
    }

    // Actions : ignore | hide (masquer le contenu) | suspend (suspendre l'utilisateur)
    public function handle(Report $report, string $action)
    {
        abort_unless($report->status === 'pending', 403);

        $target = $report->target();

        if ($action === 'ignore') {
            $status = 'ignored';
        } else {
            if ($action === 'hide' && ($target instanceof Offer || $target instanceof Review)) {
                $target->update(['is_visible' => false]);
            }

            if ($action === 'suspend') {
                // L'utilisateur concerné : l'enseignant d'une offre, l'auteur d'un avis, ou l'utilisateur lui-même
                $user = match (true) {
                    $target instanceof Offer => $target->user,
                    $target instanceof Review => $target->booking->learner,
                    $target instanceof User => $target,
                    default => null,
                };

                if ($user && ! $user->hasRole('admin')) {
                    $user->update(['status' => 'suspended']);
                }
            }

            $status = 'handled';
        }

        $report->update(['status' => $status, 'handled_by' => auth()->id()]);

        return back()->with('success', 'Signalement traité.');
    }
}
