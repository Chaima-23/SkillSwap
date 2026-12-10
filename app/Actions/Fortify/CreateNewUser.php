<?php

namespace App\Actions\Fortify;

use App\Models\Skill;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Valide et crée un compte étudiant.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => $this->passwordRules(),
            'skill' => ['required', 'string', 'max:100'],
        ])->validate();

        return DB::transaction(function () use ($input) {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'status' => 'active',
                'credits' => 3,                                   // crédits de bienvenue
            ]);

            // Tout nouveau compte est un étudiant : le rôle n'est jamais choisi dans le formulaire
            $user->assignRole('student');

            Transaction::create(['user_id' => $user->id, 'amount' => 3, 'type' => 'welcome']);

            $skill = Skill::firstOrCreate(['name' => trim($input['skill'])]);
            $user->skills()->attach($skill->id, ['type' => 'teach', 'level' => 'intermediate']);

            return $user;
        });
    }
}
