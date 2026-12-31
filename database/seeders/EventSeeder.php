<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\DirectoryEntry;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $timezone = 'America/Toronto';
        $now = Carbon::now($timezone);

        /*
        |--------------------------------------------------------------------------
        | 1. CATÉGORIES
        |--------------------------------------------------------------------------
        */

        $categoriesData = [
            [
                'name' => 'Concert',
                'slug' => 'concert',
                'description' => 'Spectacles et performances musicales.',
                'icon' => 'bi-music-note-beamed',
                'sort_order' => 1,
            ],
            [
                'name' => 'Festival',
                'slug' => 'festival',
                'description' => 'Festivals et rassemblements culturels.',
                'icon' => 'bi-stars',
                'sort_order' => 2,
            ],
            [
                'name' => 'Exposition',
                'slug' => 'exposition',
                'description' => 'Expositions artistiques et visuelles.',
                'icon' => 'bi-palette',
                'sort_order' => 3,
            ],
            [
                'name' => 'Vernissage',
                'slug' => 'vernissage',
                'description' => 'Lancements et rencontres autour des expositions.',
                'icon' => 'bi-easel',
                'sort_order' => 4,
            ],
            [
                'name' => 'Lancement',
                'slug' => 'lancement',
                'description' => 'Lancements d\'albums, de livres et de publications.',
                'icon' => 'bi-megaphone',
                'sort_order' => 5,
            ],
            [
                'name' => 'Atelier',
                'slug' => 'atelier',
                'description' => 'Ateliers pratiques et rencontres créatives.',
                'icon' => 'bi-tools',
                'sort_order' => 6,
            ],
            [
                'name' => 'Projection',
                'slug' => 'projection',
                'description' => 'Cinéma indépendant et projections.',
                'icon' => 'bi-film',
                'sort_order' => 7,
            ],
            [
                'name' => 'Rencontre',
                'slug' => 'rencontre',
                'description' => 'Discussions, conférences et rencontres.',
                'icon' => 'bi-people',
                'sort_order' => 8,
            ],
        ];

        $categories = [];

        foreach ($categoriesData as $categoryData) {
            $category = EventCategory::firstOrCreate(
                ['slug' => $categoryData['slug']],
                array_merge($categoryData, [
                    'is_active' => true,
                ])
            );

            $categories[$category->slug] = $category;
        }

        /*
        |--------------------------------------------------------------------------
        | 2. DONNÉES EXISTANTES
        |--------------------------------------------------------------------------
        */

        $artists = Artist::query()
            ->orderBy('name')
            ->get();

        $venueNames = [
            'Le Pantoum',
            'Sala Rossa',
            'P572',
            'CALAVQ',
            'Les folies passagères',
        ];

        $venues = DirectoryEntry::query()
            ->whereIn('name', $venueNames)
            ->get()
            ->keyBy('name');

        $authorId = User::query()->value('id');

        /*
        |--------------------------------------------------------------------------
        | 3. ÉVÉNEMENTS DE DÉMONSTRATION
        |--------------------------------------------------------------------------
        |
        | Les jours sont calculés à partir de la date d'exécution.
        | Les données sont volontairement fictives et servent à tester
        | l'agenda. Les liens et les images restent vides.
        |
        */

        $eventsData = [

            [
                'name' => 'INDOCILE — Scène ouverte',
                'slug' => 'indocile-scene-ouverte',
                'subtitle' => 'Une soirée pour faire du bruit autrement.',
                'description' => "Événement de démonstration INDOCILE.\n\nUne soirée consacrée aux artistes indépendants, aux découvertes musicales et aux rencontres entre créateurs.\n\nLa programmation et les informations définitives seront ajoutées lors de la préparation de l'événement.",
                'days' => 7,
                'hour' => 19,
                'duration' => 4,
                'categories' => ['concert', 'rencontre'],
                'venue' => 'Le Pantoum',
                'admission_type' => 'paid',
                'price' => 15,
                'status' => 'published',
                'featured' => true,
            ],

            [
                'name' => 'Affiches libres — Exposition collective',
                'slug' => 'affiches-libres-exposition',
                'subtitle' => 'L\'art imprimé sans permission.',
                'description ' => "Exposition fictive de démonstration.\n\nUne proposition autour de l\'affiche indépendante, de la sérigraphie, du collage et de la culture DIY.\n\nUne occasion de mettre en valeur les pratiques visuelles alternatives.",
                'days' => 14,
                'hour' => 13,
                'duration' => 5,
                'categories' => ['exposition', 'vernissage'],
                'venue' => 'P572',
                'admission_type' => 'free',
                'price' => null,
                'status' => 'published',
                'featured' => true,
            ],

            [
                'name' => 'Fabrique ton fanzine',
                'slug' => 'atelier-fabrique-ton-fanzine',
                'subtitle' => 'Papier, photocopieuse et liberté.',
                'description' => "Atelier de démonstration consacré à l'autoédition.\n\nDécouverte des bases du fanzine : conception, mise en page, reproduction et diffusion indépendante.\n\nAucun prérequis nécessaire.",
                'days' => 21,
                'hour' => 10,
                'duration' => 3,
                'categories' => ['atelier', 'rencontre'],
                'venue' => 'Les folies passagères',
                'admission_type' => 'donation',
                'price' => null,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Bruit de sous-sol',
                'slug' => 'bruit-de-sous-sol',
                'subtitle' => 'La scène indépendante à plein volume.',
                'description' => "Événement musical fictif de démonstration.\n\nUne soirée consacrée aux musiques alternatives, aux groupes émergents et aux découvertes sonores.",
                'days' => 28,
                'hour' => 20,
                'duration' => 4,
                'categories' => ['concert'],
                'venue' => 'Sala Rossa',
                'admission_type' => 'paid',
                'price' => 20,
                'status' => 'published',
                'featured' => true,
            ],

            [
                'name' => 'Cinéma hors cadre',
                'slug' => 'cinema-hors-cadre',
                'subtitle' => 'Des images qui sortent des sentiers battus.',
                'description' => "Projection fictive consacrée au cinéma indépendant.\n\nUn rendez-vous pour découvrir des œuvres alternatives, des courts métrages et des propositions expérimentales.",
                'days' => 35,
                'hour' => 19,
                'duration' => 2,
                'categories' => ['projection', 'rencontre'],
                'venue' => 'CALAVQ',
                'admission_type' => 'free',
                'price' => null,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Indépendant par nature',
                'slug' => 'independant-par-nature',
                'subtitle' => 'Rencontre autour des cultures libres.',
                'description' => "Rencontre fictive de démonstration.\n\nDiscussion autour de la création indépendante, de la diffusion culturelle et des initiatives qui font vivre les scènes locales.",
                'days' => 42,
                'hour' => 18,
                'duration' => 2,
                'categories' => ['rencontre'],
                'venue' => null,
                'admission_type' => 'free',
                'price' => null,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Papier vivant — Marché de publications',
                'slug' => 'papier-vivant-marche-publications',
                'subtitle' => 'Fanzines, livres et créations indépendantes.',
                'description' => "Marché fictif de démonstration consacré aux publications indépendantes.\n\nUne rencontre entre auteurs, illustrateurs, éditeurs autonomes et amateurs de papier.",
                'days' => 49,
                'hour' => 11,
                'duration' => 6,
                'categories' => ['festival', 'lancement'],
                'venue' => 'P572',
                'admission_type' => 'free',
                'price' => null,
                'status' => 'published',
                'featured' => true,
            ],

            [
                'name' => 'Premières impressions',
                'slug' => 'premieres-impressions',
                'subtitle' => 'Un laboratoire de création visuelle.',
                'description' => "Atelier fictif de démonstration autour de l'impression artisanale, du collage et de la création d'affiches.",
                'days' => 56,
                'hour' => 13,
                'duration' => 3,
                'categories' => ['atelier', 'exposition'],
                'venue' => null,
                'admission_type' => 'paid',
                'price' => 10,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Les voix indépendantes',
                'slug' => 'les-voix-independantes',
                'subtitle' => 'Une rencontre entre artistes et public.',
                'description' => "Rencontre fictive de démonstration.\n\nUn espace d'échange autour des parcours artistiques, de la création et des réalités de la scène indépendante.",
                'days' => 63,
                'hour' => 17,
                'duration' => 2,
                'categories' => ['rencontre'],
                'venue' => 'Les folies passagères',
                'admission_type' => 'donation',
                'price' => null,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Festival des marges',
                'slug' => 'festival-des-marges',
                'subtitle' => 'Trois univers, une scène libre.',
                'description' => "Festival fictif de démonstration INDOCILE.\n\nUne programmation multidisciplinaire réunissant musique, arts visuels et publications indépendantes.",
                'days' => 77,
                'hour' => 12,
                'duration' => 8,
                'categories' => ['festival', 'concert', 'exposition'],
                'venue' => 'Le Pantoum',
                'admission_type' => 'paid',
                'price' => 30,
                'status' => 'published',
                'featured' => true,
            ],

            [
                'name' => 'Archives de la scène libre',
                'slug' => 'archives-scene-libre',
                'subtitle' => 'Retour sur les cultures alternatives.',
                'description' => "Événement passé fictif de démonstration.\n\nCette entrée permet de tester l'affichage des archives et des événements terminés.",
                'days' => -20,
                'hour' => 19,
                'duration' => 2,
                'categories' => ['exposition', 'rencontre'],
                'venue' => 'Sala Rossa',
                'admission_type' => 'free',
                'price' => null,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Lancement — Le papier résiste',
                'slug' => 'lancement-le-papier-resiste',
                'subtitle' => 'Une publication indépendante à découvrir.',
                'description' => "Événement passé fictif de démonstration.\n\nCette fiche sert à tester les événements terminés dans l'administration.",
                'days' => -45,
                'hour' => 18,
                'duration' => 2,
                'categories' => ['lancement'],
                'venue' => null,
                'admission_type' => 'free',
                'price' => null,
                'status' => 'published',
                'featured' => false,
            ],

            [
                'name' => 'Projet musical — À confirmer',
                'slug' => 'projet-musical-a-confirmer',
                'subtitle' => 'Événement en préparation.',
                'description' => "Brouillon de démonstration.\n\nCette fiche permet de tester les événements non publiés.",
                'days' => 90,
                'hour' => 20,
                'duration' => 3,
                'categories' => ['concert'],
                'venue' => null,
                'admission_type' => 'paid',
                'price' => null,
                'status' => 'draft',
                'featured' => false,
            ],

            [
                'name' => 'Rencontre reportée',
                'slug' => 'rencontre-reportee',
                'subtitle' => 'Exemple de gestion d’un événement annulé.',
                'description' => "Fiche de démonstration pour tester le statut annulé dans l'administration.",
                'days' => 100,
                'hour' => 18,
                'duration' => 2,
                'categories' => ['rencontre'],
                'venue' => null,
                'admission_type' => 'free',
                'price' => null,
                'status' => 'cancelled',
                'featured' => false,
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | 4. CRÉATION DES ÉVÉNEMENTS
        |--------------------------------------------------------------------------
        */

        foreach ($eventsData as $index => $item) {

            $localStart = $now->copy()
                ->addDays($item['days'])
                ->setTime($item['hour'], 0);

            $localEnd = $localStart->copy()
                ->addHours($item['duration']);

            $venue = !empty($item['venue'])
                ? $venues->get($item['venue'])
                : null;

            $data = [
                'author_id' => $authorId,

                'directory_entry_id' => $venue?->id,

                'name' => $item['name'],
                'slug' => $item['slug'],
                'subtitle' => $item['subtitle'],
                'description' => $item['description'] ?? 'Description à venir.',

                'poster' => null,
                'cover_image' => null,
                'cover_image_alt' => null,

                'starts_at' => $localStart->copy()->utc(),
                'ends_at' => $localEnd->copy()->utc(),
                'timezone' => $timezone,
                'is_all_day' => false,

                'venue_name' => $venue?->name,
                'venue_address' => $venue?->address,
                'city' => $venue?->city,
                'region' => $venue?->region ?? 'Québec',
                'country' => $venue?->country ?? 'Canada',

                'admission_type' => $item['admission_type'],
                'price' => $item['price'],
                'currency' => 'CAD',

                'ticket_url' => null,
                'website' => null,

                'status' => $item['status'],
                'is_featured' => $item['featured'],

                'published_at' => $item['status'] === 'published'
                    ? $now->copy()->subDays(2)->utc()
                    : null,

                'views_count' => 0,
            ];

            /*
             * Ne pas écraser les événements existants.
             * Restaurer une éventuelle fiche supprimée logiquement.
             */

            $event = Event::withTrashed()
                ->where('slug', $item['slug'])
                ->first();

            if ($event) {
                if ($event->trashed()) {
                    $event->restore();
                }
            } else {
                $event = Event::create($data);
            }

            /*
             * Associer les catégories.
             */

            $categoryIds = collect($item['categories'])
                ->map(fn($slug) => $categories[$slug]->id)
                ->all();

            $event->categories()->syncWithoutDetaching($categoryIds);

            /*
             * Associer les artistes déjà présents.
             */

            if ($artists->isNotEmpty()) {
                $artist = $artists->get($index % $artists->count());

                $event->artists()->syncWithoutDetaching([
                    $artist->id,
                ]);
            }
        }

        $this->command?->info('Événements INDOCILE créés ou vérifiés avec succès.');
        $this->command?->info('Catégories : ' . count($categoriesData));
        $this->command?->info('Événements de démonstration : ' . count($eventsData));
        $this->command?->info('Artistes disponibles : ' . $artists->count());
        $this->command?->info('Lieux associés : ' . $venues->count());
    }
}
