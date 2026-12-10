<?php

namespace Database\Seeders;

use App\Models\Offer;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        $offers = [
            ['sara@skillswap.tn', 'Montage vidéo', 'Montage vidéo pour débutants', 'Débutant', 1, 'Maîtrisez les bases du montage : coupes, rythme, sons et export.'],
            ['yassine@skillswap.tn', 'Algorithmique', 'Algorithmique en Python', 'Intermédiaire', 1, 'Boucles, listes, récursivité et complexité avec exercices.'],
            ['amal@skillswap.tn', 'Anglais', 'Conversation en anglais', 'Tous niveaux', 1, 'Gagnez en aisance à l\'oral avec des mises en situation.'],
            ['omar@skillswap.tn', 'Laravel', 'Bases de Laravel et Blade', 'Débutant', 2, 'Routes, vues Blade, composants et premiers pas vers un projet web.'],
            ['nour@skillswap.tn', 'Mathématiques', 'Analyse mathématique : révisions', 'Intermédiaire', 1, 'Limites, dérivées, intégrales : méthode et exercices types.'],
            ['rami@skillswap.tn', 'Guitare', 'Initiation à la guitare', 'Débutant', 1, 'Accords de base, rythmique et votre premier morceau.'],
        ];

        foreach ($offers as [$email, $skill, $title, $level, $duration, $description]) {
            Offer::create([
                'user_id' => User::where('email', $email)->first()->id,
                'skill_id' => Skill::where('name', $skill)->first()->id,
                'title' => $title,
                'description' => $description,
                'level' => $level,
                'duration' => $duration,
            ]);
        }
    }
}