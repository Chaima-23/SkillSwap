<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Droits de départ, écrits dans le code (versionnés dans Git). Cours P3, chapitre 5.5.
 *
 * Matrice (nom de permission = ressource.action) :
 *
 *   permission          ce qu'elle autorise                          admin   student
 *   dashboard.view      voir le tableau de bord /admin                 ✓        
 *   user.manage         lister, suspendre, réactiver les comptes       ✓
 *   role.manage         page « Rôles et droits », rôle des comptes     ✓
 *   moderation.manage   masquer / supprimer offres et avis             ✓        
 *   report.handle       traiter les signalements (ignorer, masquer)    ✓        
 *   category.manage     CRUD des catégories                            ✓
 *
 * « admin » n'a aucune permission en base : Gate::before (AppServiceProvider) lui donne tous les droits.
 * « student » n'a aucune permission d'administration (moindre privilège) : son espace est protégé
 * par le middleware role:student et par les policies (offres, séances).
 */
class RolePermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view',
        'user.manage',
        'role.manage',
        'moderation.manage',
        'report.handle',
        'category.manage',
    ];

    public function run(): void
    {
        // Vide le cache des droits avant de les modifier
         app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name);
        }

        Role::findOrCreate('admin');

        $student = Role::findOrCreate('student');
        $student->syncPermissions([]);

        $moderator = Role::findOrCreate('moderator');

        $moderator->syncPermissions([
            'dashboard.view',
            'moderation.manage',
            'report.handle',
        ]);
    }
        
}

