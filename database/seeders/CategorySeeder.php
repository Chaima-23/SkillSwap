<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Informatique', 'description' => 'Programmation, web, algorithmique', 'icon' => 'bi-code-slash', 'color' => '#5B3DF5'],
            ['name' => 'Langues', 'description' => 'Anglais, français, allemand', 'icon' => 'bi-translate', 'color' => '#12C2B0'],
            ['name' => 'Design', 'description' => 'Vidéo, UI, graphisme', 'icon' => 'bi-palette', 'color' => '#FF6B8B'],
            ['name' => 'Sciences', 'description' => 'Mathématiques, physique', 'icon' => 'bi-calculator', 'color' => '#3B82F6'],
            ['name' => 'Musique', 'description' => 'Instruments et théorie', 'icon' => 'bi-music-note-beamed', 'color' => '#FF8A4C'],
            ['name' => 'Business', 'description' => 'Pitch, gestion, marketing', 'icon' => 'bi-graph-up-arrow', 'color' => '#A855F7'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
