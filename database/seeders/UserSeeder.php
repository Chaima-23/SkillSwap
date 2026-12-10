<?php

namespace Database\Seeders;

use App\Models\Skill;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // L'unique administrateur de la plateforme : il n'existe aucun formulaire pour en créer d'autres
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@skillswap.tn',
            'password' => 'password',
            'status' => 'active',
            'credits' => 0,
        ]);
        $admin->assignRole('admin');

        // [nom, email, filière, compétence enseignée, ancienneté en mois]
        $students = [
            ['Sara Ben Ali', 'sara@skillswap.tn', 'Génie informatique', 'Montage vidéo', 5],
            ['Yassine Mejri', 'yassine@skillswap.tn', 'Génie informatique', 'Algorithmique', 4],
            ['Amal Khelifi', 'amal@skillswap.tn', 'Langues appliquées', 'Anglais', 3],
            ['Omar Trabelsi', 'omar@skillswap.tn', 'Génie logiciel', 'Laravel', 2],
            ['Nour Haddad', 'nour@skillswap.tn', 'Mathématiques', 'Mathématiques', 1],
            ['Rami Gharbi', 'rami@skillswap.tn', 'Musicologie', 'Guitare', 0],
        ];

        foreach ($students as [$name, $email, $field, $skill, $monthsAgo]) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password',
                'field_of_study' => $field,
                'status' => 'active',
                'credits' => 3,                       // crédits de bienvenue
            ]);

            // date d'inscription étalée pour des statistiques réalistes
            $user->forceFill(['created_at' => now()->subMonths($monthsAgo)])->save();

            $user->assignRole('student');

            Transaction::create(['user_id' => $user->id, 'amount' => 3, 'type' => 'welcome']);

            $user->skills()->attach(Skill::where('name', $skill)->first()->id, ['type' => 'teach', 'level' => 'intermediate']);
        }
    }
}
