<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer le rôle administrateur
        $adminRole = Role::where('slug', 'admin')->first();

        if (!$adminRole) {
            throw new RuntimeException(
                'Le rôle admin est introuvable. Exécute RoleSeeder en premier.'
            );
        }

        // Informations du compte administrateur
        $name = env('ADMIN_NAME', 'Administrateur INDOCILE');
        $email = env('ADMIN_EMAIL', 'admin@indocile.test');
        $password = env('ADMIN_PASSWORD');

        if (!$password) {
            throw new RuntimeException(
                'Définis ADMIN_PASSWORD dans ton fichier .env.'
            );
        }

        // Trouver ou créer le compte
        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        // Attribuer les droits administrateur
        $admin->forceFill([
            'role_id' => $adminRole->id,
            'is_active' => true,
            'email_verified_at' => $admin->email_verified_at ?? now(),
        ])->save();

        $this->command->info('Compte administrateur INDOCILE configuré.');
        $this->command->info('Courriel : ' . $email);
    }
}
