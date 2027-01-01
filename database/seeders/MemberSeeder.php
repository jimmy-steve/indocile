<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\MemberProfile;
use App\Models\MemberStatusHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $memberRole = Role::where('slug', 'member')->first();

        if (!$memberRole) {
            $this->command->warn('Le rôle member est introuvable. MemberSeeder ignoré.');

            return;
        }

        $members = [
            [
                'name' => 'Alexandre Beaulieu',
                'email' => 'alexandre@example.com',
                'username' => 'alexbeaulieu',
                'display_name' => 'Alex B.',
                'biography' => 'Passionné de musique indépendante, de culture alternative et de découvertes locales.',
                'approval_status' => 'approved',
                'is_active' => true,
                'is_public' => true,
            ],
            [
                'name' => 'Camille Roy',
                'email' => 'camille@example.com',
                'username' => 'camilleroy',
                'display_name' => 'Camille',
                'biography' => 'Photographie, arts visuels et scènes émergentes.',
                'approval_status' => 'approved',
                'is_active' => true,
                'is_public' => true,
            ],
            [
                'name' => 'Maxime Gagnon',
                'email' => 'maxime@example.com',
                'username' => 'maxgagnon',
                'display_name' => 'Max G.',
                'biography' => 'Amateur de punk, de fanzines et de culture DIY.',
                'approval_status' => 'approved',
                'is_active' => true,
                'is_public' => false,
            ],
            [
                'name' => 'Sarah Tremblay',
                'email' => 'sarah@example.com',
                'username' => 'sarahtremblay',
                'display_name' => 'Sarah T.',
                'biography' => 'À la découverte des artistes et des initiatives indépendantes.',
                'approval_status' => 'pending',
                'is_active' => true,
                'is_public' => true,
            ],
            [
                'name' => 'Étienne Morin',
                'email' => 'etienne@example.com',
                'username' => 'etiennemorin',
                'display_name' => 'Étienne',
                'biography' => 'Musique underground et événements culturels.',
                'approval_status' => 'pending',
                'is_active' => true,
                'is_public' => true,
            ],
            [
                'name' => 'Julie Fortin',
                'email' => 'julie@example.com',
                'username' => 'juliefortin',
                'display_name' => 'Julie F.',
                'biography' => 'Membre de la communauté INDOCILE.',
                'approval_status' => 'rejected',
                'is_active' => true,
                'is_public' => false,
            ],
            [
                'name' => 'David Lavoie',
                'email' => 'david@example.com',
                'username' => 'davidlavoie',
                'display_name' => 'David',
                'biography' => 'Curieux de culture indépendante.',
                'approval_status' => 'approved',
                'is_active' => false,
                'is_public' => true,
            ],
        ];

        foreach ($members as $data) {

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $memberRole->id,
                    'is_active' => $data['is_active'],
                    'approval_status' => $data['approval_status'],
                    'approved_at' => $data['approval_status'] === 'approved'
                        ? now()
                        : null,
                ]
            );

            MemberProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'username' => $data['username'],
                    'display_name' => $data['display_name'],
                    'biography' => $data['biography'],
                    'is_public' => $data['is_public'],
                ]
            );

            MemberStatusHistory::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'new_status' => $data['approval_status'],
                ],
                [
                    'previous_status' => null,
                    'changed_by' => null,
                    'note' => 'Statut initial créé par le seeder.',
                ]
            );
        }

        $this->command->info('Les profils de démonstration INDOCILE ont été créés.');
    }
}
