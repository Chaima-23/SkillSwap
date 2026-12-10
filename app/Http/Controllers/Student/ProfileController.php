<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Skill;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('student.profile', [
            'user' => $user,
            'taught' => $user->taughtSkills()->get(),
            'learned' => $user->learnedSkills()->get(),
            'rating' => round((float) $user->receivedReviews()->where('is_visible', true)->avg('rating'), 1),
            'reviewsCount' => $user->receivedReviews()->where('is_visible', true)->count(),
        ]);
    }

    public function update(UpdateProfileRequest $request)
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Profil mis à jour.');
    }

    // Ajouter une compétence à enseigner ou à apprendre (table pivot skill_user)
    public function storeSkill(StoreSkillRequest $request)
    {
        $data = $request->validated();
        $skill = Skill::firstOrCreate(['name' => trim($data['name'])]);

        $request->user()->skills()->syncWithoutDetaching([$skill->id => ['type' => $data['type'], 'level' => 'intermediate']]);
        $request->user()->skills()->updateExistingPivot($skill->id, ['type' => $data['type']]);

        return back()->with('success', 'Compétence ajoutée.');
    }

    public function destroySkill(Skill $skill)
    {
        auth()->user()->skills()->detach($skill->id);

        return back()->with('success', 'Compétence retirée.');
    }
}
