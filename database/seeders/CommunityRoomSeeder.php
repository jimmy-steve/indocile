<?php

namespace Database\Seeders;

use App\Models\CommunityRoom;
use Illuminate\Database\Seeder;

class CommunityRoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Culture libre',
                'slug' => 'culture-libre',
                'description' => 'Idées, découvertes, débats et contre-culture.',
                'color' => '#d92727',
                'icon' => 'bi-book',
                'sort_order' => 1,
            ],
            [
                'name' => 'Musique',
                'slug' => 'musique',
                'description' => 'Groupes, albums, concerts et découvertes musicales.',
                'color' => '#e0ad28',
                'icon' => 'bi-music-note-beamed',
                'sort_order' => 2,
            ],
            [
                'name' => 'Création DIY',
                'slug' => 'creation-diy',
                'description' => 'Projets, illustrations, photographie et fabrication.',
                'color' => '#4382bb',
                'icon' => 'bi-palette',
                'sort_order' => 3,
            ],
            [
                'name' => 'Discussions libres',
                'slug' => 'discussions-libres',
                'description' => 'Les conversations qui ne rentrent dans aucune case.',
                'color' => '#4c9a63',
                'icon' => 'bi-chat-square-text',
                'sort_order' => 4,
            ],
        ];

        foreach ($rooms as $room) {
            CommunityRoom::updateOrCreate(
                ['slug' => $room['slug']],
                array_merge($room, ['is_active' => true])
            );
        }
    }
}
