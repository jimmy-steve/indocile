<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrateur',
                'slug' => 'admin',
                'description' => 'Gestion complète de la plateforme INDOCILE.',
            ],
            [
                'name' => 'Éditeur',
                'slug' => 'editor',
                'description' => 'Gestion des contenus et publications.',
            ],
            [
                'name' => 'Membre',
                'slug' => 'member',
                'description' => 'Accès à l’espace membre INDOCILE.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                ]
            );
        }

        $memberRoleId = Role::where('slug', 'member')->value('id');

        // Les utilisateurs existants deviennent membres par défaut.
        User::whereNull('role_id')->update([
            'role_id' => $memberRoleId,
        ]);
    }
}
