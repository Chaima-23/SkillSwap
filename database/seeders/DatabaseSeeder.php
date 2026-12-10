<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // L'ordre compte : chaque seeder dépend des précédents
        $this->call([
            RolePermissionSeeder::class,
            CategorySeeder::class,
            SkillSeeder::class,
            UserSeeder::class,
            OfferSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
