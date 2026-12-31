<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\ArtistMembership;
use App\Models\Album;
use App\Models\Genre;
use App\Models\RecordLabel;
use App\Models\Track;
use Illuminate\Database\Seeder;

class MusicalSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Genres musicaux
        |--------------------------------------------------------------------------
        */

        $genresData = [
            ['name' => 'Punk rock', 'slug' => 'punk-rock'],
            ['name' => 'Post-punk', 'slug' => 'post-punk'],
            ['name' => 'Rock alternatif', 'slug' => 'rock-alternatif'],
            ['name' => 'Indie rock', 'slug' => 'indie-rock'],
            ['name' => 'Folk indépendant', 'slug' => 'folk-independant'],
            ['name' => 'Électronique', 'slug' => 'electronique'],
        ];

        $genres = [];

        foreach ($genresData as $data) {
            $genres[$data['slug']] = Genre::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'is_active' => true,
                    'sort_order' => count($genres),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Maison de disques
        |--------------------------------------------------------------------------
        */

        $label = RecordLabel::updateOrCreate(
            ['slug' => 'disques-souterrains'],
            [
                'name' => 'Disques Souterrains',
                'description' => 'Maison de disques fictive consacrée aux musiques indépendantes et aux projets hors des sentiers battus.',
                'city' => 'Montréal',
                'region' => 'Québec',
                'country' => 'Canada',
                'website' => null,
                'status' => RecordLabel::STATUS_PUBLISHED,
                'is_featured' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Artistes et créateurs
        |--------------------------------------------------------------------------
        */

        $artistsData = [

            [
                'slug' => 'les-failles',
                'name' => 'Les Failles',
                'subtitle' => 'Groupe punk / post-punk indépendant',
                'type' => Artist::TYPE_GROUP,
                'biography' => 'Les Failles est un groupe fictif de la scène indépendante québécoise. Entre guitares abrasives, textes sans compromis et énergie brute, le groupe refuse les formats préfabriqués.',
                'genres' => ['punk rock', 'post-punk'],
                'city' => 'Montréal',
                'region' => 'Québec',
                'is_featured' => true,
            ],

            [
                'slug' => 'la-chambre-rouge',
                'name' => 'La Chambre Rouge',
                'subtitle' => 'Groupe rock alternatif',
                'type' => Artist::TYPE_GROUP,
                'biography' => 'La Chambre Rouge explore les contrastes entre mélodies sombres, guitares saturées et compositions indépendantes.',
                'genres' => ['rock alternatif', 'indie rock'],
                'city' => 'Laval',
                'region' => 'Québec',
                'is_featured' => true,
            ],

            [
                'slug' => 'emile-vandal',
                'name' => 'Émile Vandal',
                'subtitle' => 'Musicien / guitare et voix',
                'type' => Artist::TYPE_SOLO,
                'biography' => 'Musicien indépendant, Émile Vandal développe un univers musical brut où se rencontrent punk, rock et textes personnels.',
                'genres' => ['punk rock', 'indie rock'],
                'city' => 'Montréal',
                'region' => 'Québec',
            ],

            [
                'slug' => 'maude-rivard',
                'name' => 'Maude Rivard',
                'subtitle' => 'Musicienne / basse et voix',
                'type' => Artist::TYPE_SOLO,
                'biography' => 'Bassiste et autrice-compositrice, Maude Rivard participe à différents projets musicaux indépendants.',
                'genres' => ['post-punk', 'rock alternatif'],
                'city' => 'Montréal',
                'region' => 'Québec',
            ],

            [
                'slug' => 'noemie-berube',
                'name' => 'Noémie Bérubé',
                'subtitle' => 'Photographie indépendante',
                'type' => Artist::TYPE_SOLO,
                'biography' => 'Photographe fictive qui documente les scènes locales, les lieux alternatifs et les gens qui font vivre la culture indépendante.',
                'genres' => [],
                'city' => 'Joliette',
                'region' => 'Québec',
                'is_featured' => true,
            ],

            [
                'slug' => 'simon-lecuyer',
                'name' => 'Simon Lécuyer',
                'subtitle' => 'Illustration / arts visuels',
                'type' => Artist::TYPE_SOLO,
                'biography' => 'Illustrateur indépendant dont le travail emprunte aux affiches de spectacles, aux fanzines et à l\'esthétique DIY.',
                'genres' => [],
                'city' => 'Terrebonne',
                'region' => 'Québec',
            ],

            [
                'slug' => 'clara-desrosiers',
                'name' => 'Clara Desrosiers',
                'subtitle' => 'Écriture / poésie',
                'type' => Artist::TYPE_SOLO,
                'biography' => 'Autrice fictive qui explore la poésie, les textes courts et les formes d’écriture indépendantes.',
                'genres' => [],
                'city' => 'Repentigny',
                'region' => 'Québec',
            ],

            [
                'slug' => 'atelier-basse-cour',
                'name' => 'Atelier Basse-Cour',
                'subtitle' => 'Collectif de création DIY',
                'type' => Artist::TYPE_COLLECTIVE,
                'biography' => 'Collectif fictif réunissant des créateurs autour de l’artisanat, de l’impression artisanale, des objets uniques et de la culture DIY.',
                'genres' => [],
                'city' => 'Lanaudière',
                'region' => 'Québec',
                'is_featured' => true,
            ],
        ];

        $artists = [];

        foreach ($artistsData as $data) {
            $slug = $data['slug'];

            $artist = Artist::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'subtitle' => $data['subtitle'],
                    'type' => $data['type'],
                    'biography' => $data['biography'],
                    'genres' => $data['genres'],
                    'city' => $data['city'],
                    'region' => $data['region'],
                    'country' => 'Canada',
                    'status' => Artist::STATUS_PUBLISHED,
                    'published_at' => now(),
                    'is_featured' => $data['is_featured'] ?? false,
                ]
            );

            $artists[$slug] = $artist;

            // Association aux genres relationnels.
            $genreIds = [];

            foreach ($data['genres'] as $genreName) {
                $genreSlug = \Illuminate\Support\Str::slug($genreName);

                if (isset($genres[$genreSlug])) {
                    $genreIds[] = $genres[$genreSlug]->id;
                }
            }

            $artist->genresRelation()->sync($genreIds);
        }

        /*
        |--------------------------------------------------------------------------
        | Membres et historique des groupes
        |--------------------------------------------------------------------------
        */

        $memberships = [
            [
                'group' => 'les-failles',
                'member' => 'emile-vandal',
                'role' => 'Membre fondateur',
                'instrument' => 'Guitare et voix',
                'joined_at' => '2022-03-01',
                'left_at' => null,
                'is_current' => true,
                'sort_order' => 1,
            ],
            [
                'group' => 'les-failles',
                'member' => 'maude-rivard',
                'role' => 'Membre',
                'instrument' => 'Basse et voix',
                'joined_at' => '2022-06-15',
                'left_at' => null,
                'is_current' => true,
                'sort_order' => 2,
            ],
            [
                'group' => 'la-chambre-rouge',
                'member' => 'emile-vandal',
                'role' => 'Ancien membre',
                'instrument' => 'Guitare',
                'joined_at' => '2020-01-10',
                'left_at' => '2021-11-30',
                'is_current' => false,
                'sort_order' => 1,
            ],
        ];


        foreach ($memberships as $data) {
            $groupId = $artists[$data['group']]->id;
            $memberId = $artists[$data['member']]->id;

            $membership = ArtistMembership::query()
                ->where('group_id', $groupId)
                ->where('member_id', $memberId)
                ->whereDate('joined_at', $data['joined_at'])
                ->first();

            if (!$membership) {
                $membership = new ArtistMembership();

                $membership->group_id = $groupId;
                $membership->member_id = $memberId;
                $membership->joined_at = $data['joined_at'];
            }

            $membership->role = $data['role'];
            $membership->instrument = $data['instrument'];
            $membership->left_at = $data['left_at'];
            $membership->is_current = $data['is_current'];
            $membership->sort_order = $data['sort_order'];
            $membership->notes = null;

            $membership->save();
        }


        /*
        |--------------------------------------------------------------------------
        | Albums
        |--------------------------------------------------------------------------
        */

        $albumsData = [
            [
                'slug' => 'personne-ne-nous-attend',
                'title' => 'Personne ne nous attend',
                'subtitle' => 'Premier EP',
                'artist' => 'les-failles',
                'type' => 'ep',
                'release_date' => '2025-05-16',
                'description' => 'Un premier EP fictif, enregistré en marge des circuits traditionnels.',
                'genres' => ['punk-rock', 'post-punk'],
                'featured' => true,
                'tracks' => [
                    'Personne ne nous attend',
                    'Les murs ont des oreilles',
                    'Rien à vendre',
                ],
            ],
            [
                'slug' => 'lumiere-artificielle',
                'title' => 'Lumière artificielle',
                'subtitle' => 'Album indépendant',
                'artist' => 'la-chambre-rouge',
                'type' => 'album',
                'release_date' => '2024-10-04',
                'description' => 'Un album fictif aux sonorités alternatives et aux ambiances nocturnes.',
                'genres' => ['rock-alternatif', 'indie-rock'],
                'featured' => true,
                'tracks' => [
                    'Lumière artificielle',
                    'Dernier étage',
                    'La ville dort',
                    'Après minuit',
                ],
            ],
        ];

        foreach ($albumsData as $data) {
            $album = Album::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'author_id' => null,
                    'record_label_id' => $label->id,
                    'title' => $data['title'],
                    'subtitle' => $data['subtitle'],
                    'description' => $data['description'],
                    'type' => $data['type'],
                    'release_date' => $data['release_date'],
                    'catalog_number' => strtoupper(substr($data['slug'], 0, 6)),
                    'format' => 'Numérique',
                    'status' => Album::STATUS_PUBLISHED,
                    'published_at' => now(),
                    'is_featured' => $data['featured'],
                ]
            );

            $primaryArtist = $artists[$data['artist']];

            $album->artists()->sync([
                $primaryArtist->id => [
                    'role' => 'primary',
                    'is_primary' => true,
                    'sort_order' => 0,
                ],
            ]);

            $albumGenreIds = [];

            foreach ($data['genres'] as $genreSlug) {
                if (isset($genres[$genreSlug])) {
                    $albumGenreIds[] = $genres[$genreSlug]->id;
                }
            }

            $album->genres()->sync($albumGenreIds);

            /*
            | Pistes
            */

            foreach ($data['tracks'] as $index => $trackTitle) {
                $track = Track::updateOrCreate(
                    [
                        'album_id' => $album->id,
                        'disc_number' => 1,
                        'track_number' => $index + 1,
                    ],
                    [
                        'title' => $trackTitle,
                        'duration_seconds' => null,
                        'description' => null,
                    ]
                );

                $track->artists()->sync([
                    $primaryArtist->id => [
                        'role' => 'performer',
                        'instrument' => null,
                        'credited_as' => $primaryArtist->name,
                        'sort_order' => 0,
                    ],
                ]);
            }
        }
    }
}
