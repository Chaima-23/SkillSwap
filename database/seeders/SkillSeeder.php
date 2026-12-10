<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'Montage vidéo' => 'Design',
            'Algorithmique' => 'Informatique',
            'Anglais' => 'Langues',
            'Laravel' => 'Informatique',
            'Mathématiques' => 'Sciences',
            'Guitare' => 'Musique',
            'Prise de parole' => 'Business',
            'Figma' => 'Design',
        ];

        foreach ($skills as $name => $categoryName) {
            Skill::create([
                'name' => $name,
                'category_id' => Category::where('name', $categoryName)->first()->id,
            ]);
        }
    }
}