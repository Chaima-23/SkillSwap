<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Models\Offer;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        return view('student.reports', [
            'offers' => Offer::visible()->where('user_id', '!=', $user->id)->orderBy('title')->get(),
            'reviews' => Review::where('is_visible', true)->with('booking.offer')->latest()->take(30)->get(),
            'users' => User::role('student')->where('id', '!=', $user->id)->orderBy('name')->get(),
            'reports' => $user->reports()->latest()->get(),
            'selected' => $request->query('target'),
        ]);
    }

    public function store(StoreReportRequest $request)
    {
        $data = $request->validated();
        [$type, $id] = explode(':', $data['target']);

        // L'élément signalé doit exister
        match ($type) {
            'offer' => Offer::findOrFail($id),
            'review' => Review::findOrFail($id),
            'user' => User::findOrFail($id),
        };

        if ($type === 'user' && (int) $id === $request->user()->id) {
            return back()->withInput()->with('error', 'Vous ne pouvez pas vous signaler vous-même.');
        }

        Report::create([
            'reporter_id' => $request->user()->id,
            'target_type' => $type,
            'target_id' => $id,
            'reason' => $data['reason'],
            'description' => $data['description'],
            'status' => 'pending',
        ]);

        return to_route('student.reports')->with('success', 'Signalement envoyé à l\'équipe de modération.');
    }
}
