<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Skill;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function index()
    {
        return view('student.offers.index', [
            'offers' => auth()->user()->offers()->with('skill.category')->latest()->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreOfferRequest $request)
    {
        $data = $request->validated();

        $skill = Skill::firstOrCreate(['name' => trim($data['skill'])], ['category_id' => $data['category_id'] ?? null]);

        $offer = $request->user()->offers()->create([
            'skill_id' => $skill->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'level' => $data['level'],
            'duration' => $data['duration'],
        ]);

        return to_route('student.offers')->with('success', 'Offre publiée.');
    }

    #[Authorize('update', 'offer')]
    public function update(UpdateOfferRequest $request, Offer $offer)
    {
        $data = $request->validated();

        $skill = Skill::firstOrCreate(['name' => trim($data['skill'])], ['category_id' => $data['category_id'] ?? null]);

        $offer->update([
            'skill_id' => $skill->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'level' => $data['level'],
            'duration' => $data['duration'],
        ]);

        return to_route('student.offers')->with('success', 'Offre modifiée.');
    }

    #[Authorize('delete', 'offer')]
    public function destroy(Offer $offer)
    {
        // On ne supprime pas une offre qui a encore des séances à honorer
        if ($offer->bookings()->whereIn('status', ['pending', 'accepted'])->exists()) {
            return back()->with('error', 'Cette offre a des séances en cours : terminez ou annulez-les d\'abord.');
        }

        // Supprime aussi les PDF des anciennes séances de cette offre
        $offer->bookings()->whereNotNull('document_path')->pluck('document_path')->each(fn ($path) => Storage::delete($path));

        $offer->delete();

        return to_route('student.offers')->with('success', 'Offre supprimée.');
    }
}
