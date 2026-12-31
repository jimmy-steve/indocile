<?php

namespace Database\Seeders;

use App\Models\DirectoryCategory;
use App\Models\DirectoryEntry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DirectorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | 1. CATÉGORIES PRINCIPALES
            |--------------------------------------------------------------------------
            |
            | Ces quatre catégories correspondent directement aux univers
            | éditoriaux de la page publique INDOCILE.
            |
            */

            $categories = [

                [
                    'name' => 'Culture',
                    'slug' => 'culture',
                    'description' => 'Idées, mouvements, découvertes et initiatives qui font vivre la culture indépendante.',
                    'icon' => 'bi bi-lightbulb',
                    'sort_order' => 1,
                ],

                [
                    'name' => 'Musique',
                    'slug' => 'musique',
                    'description' => 'Labels indépendants, salles, groupes, studios et scènes musicales alternatives.',
                    'icon' => 'bi bi-music-note-beamed',
                    'sort_order' => 2,
                ],

                [
                    'name' => 'Création',
                    'slug' => 'creation',
                    'description' => 'Artistes, collectifs, ateliers, pratiques artistiques et initiatives créatives.',
                    'icon' => 'bi bi-brush',
                    'sort_order' => 3,
                ],

                [
                    'name' => 'Publications',
                    'slug' => 'publications',
                    'description' => 'Fanzines, revues, maisons d’édition et médias indépendants.',
                    'icon' => 'bi bi-journal-richtext',
                    'sort_order' => 4,
                ],

            ];

            foreach ($categories as $data) {
                DirectoryCategory::updateOrCreate(
                    ['slug' => $data['slug']],
                    [
                        'name' => $data['name'],
                        'description' => $data['description'],
                        'icon' => $data['icon'],
                        'is_active' => true,
                        'sort_order' => $data['sort_order'],
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. RÉCUPÉRATION DES CATÉGORIES
            |--------------------------------------------------------------------------
            */

            $categoryIds = DirectoryCategory::query()
                ->whereIn('slug', [
                    'culture',
                    'musique',
                    'creation',
                    'publications',
                ])
                ->pluck('id', 'slug');

            /*
            |--------------------------------------------------------------------------
            | 3. FICHES DU RÉPERTOIRE
            |--------------------------------------------------------------------------
            |
            | Les fiches ci-dessous sont des premières entrées réelles.
            | Les informations de contact non vérifiées sont laissées vides.
            |
            */

            $entries = [

                // ---------------------------------------------------------
                // LE PANTOUM
                // ---------------------------------------------------------

                [
                    'name' => 'Le Pantoum',
                    'slug' => 'le-pantoum',
                    'subtitle' => 'Complexe de création musicale indépendant',

                    'description' => '
                        Le Pantoum est un complexe de création musicale situé à Québec.
                        Animé par une communauté de travailleurs et travailleuses
                        du milieu culturel, il contribue au développement de la scène
                        indépendante par la diffusion, la création, les résidences,
                        les studios et les espaces de répétition.

                        Un lieu de rencontre pour les artistes émergents et les
                        propositions musicales qui sortent des circuits habituels.
                    ',

                    'website' => 'https://www.lepantoum.com/',
                    'email' => null,
                    'phone' => '418-564-6839',

                    'address' => null,
                    'city' => 'Québec',
                    'region' => 'Capitale-Nationale',
                    'country' => 'Canada',

                    'categories' => [
                        'culture',
                        'musique',
                    ],

                    'is_featured' => true,
                ],

                // ---------------------------------------------------------
                // LA SALA ROSSA
                // ---------------------------------------------------------

                [
                    'name' => 'La Sala Rossa',
                    'slug' => 'la-sala-rossa',
                    'subtitle' => 'Salle de diffusion et de rencontres culturelles',

                    'description' => '
                        La Sala Rossa est un lieu montréalais reconnu pour sa
                        programmation indépendante et éclectique.

                        Musique, cabaret, projections, soirées DJ et poésie
                        s’y rencontrent dans un espace qui participe depuis
                        longtemps à la vitalité de la scène culturelle montréalaise.
                    ',

                    'website' => 'https://www.casadelpopolo.com/',
                    'email' => null,
                    'phone' => null,

                    'address' => '4848, boulevard Saint-Laurent',
                    'city' => 'Montréal',
                    'region' => 'Montréal',
                    'country' => 'Canada',

                    'categories' => [
                        'culture',
                        'musique',
                    ],

                    'is_featured' => true,
                ],

                // ---------------------------------------------------------
                // P572
                // ---------------------------------------------------------

                [
                    'name' => 'P572',
                    'slug' => 'p572',
                    'subtitle' => 'Maison de disques, livres et publications indépendantes',

                    'description' => '
                        P572 est une maison de disques indépendante basée à Québec.
                        Le projet rassemble musique, édition et culture DIY.

                        En plus de produire et distribuer des disques, P572
                        développe un univers éditorial comprenant des livres
                        et des fanzines réalisés autour de ses artistes
                        et de ses collaborations.
                    ',

                    'website' => 'https://www.p572.com/',
                    'email' => null,
                    'phone' => null,

                    'address' => null,
                    'city' => 'Québec',
                    'region' => 'Capitale-Nationale',
                    'country' => 'Canada',

                    'categories' => [
                        'musique',
                        'publications',
                    ],

                    'is_featured' => true,
                ],

                // ---------------------------------------------------------
                // THOUSAND ISLANDS RECORDS
                // ---------------------------------------------------------

                [
                    'name' => 'Thousand Islands Records',
                    'slug' => 'thousand-islands-records',
                    'subtitle' => 'Label indépendant basé à Montréal',

                    'description' => '
                        Thousand Islands Records est une maison de disques
                        indépendante montréalaise.

                        Le label contribue à la diffusion de projets musicaux
                        indépendants et à la circulation de productions
                        alternatives au Québec et ailleurs.
                    ',

                    'website' => 'https://thousandislandsrecords.ca/',
                    'email' => null,
                    'phone' => null,

                    'address' => null,
                    'city' => 'Montréal',
                    'region' => 'Montréal',
                    'country' => 'Canada',

                    'categories' => [
                        'musique',
                    ],

                    'is_featured' => false,
                ],

                // ---------------------------------------------------------
                // RETURN TO ANALOG
                // ---------------------------------------------------------

                [
                    'name' => 'Return To Analog Records',
                    'slug' => 'return-to-analog-records',
                    'subtitle' => 'Label indépendant et rééditions musicales',

                    'description' => '
                        Fondé à Montréal en 2014, Return To Analog Records
                        s’intéresse à la redécouverte et à la mise en valeur
                        du patrimoine musical québécois, canadien et international.

                        Le label propose des rééditions et des productions
                        destinées aux amateurs de musique et aux collectionneurs.
                    ',

                    'website' => 'https://returntoanalogrecords.com/',
                    'email' => null,
                    'phone' => null,

                    'address' => null,
                    'city' => 'Montréal',
                    'region' => 'Montréal',
                    'country' => 'Canada',

                    'categories' => [
                        'musique',
                        'culture',
                    ],

                    'is_featured' => false,
                ],

                // ---------------------------------------------------------
                // COLLECTIF DES ATELIERS LIBRES EN ARTS VISUELS DE QUÉBEC
                // ---------------------------------------------------------

                [
                    'name' => 'Collectif des ateliers libres en arts visuels de Québec',
                    'slug' => 'collectif-ateliers-libres-arts-visuels-quebec',
                    'subtitle' => 'Collectif d’artistes en arts visuels',

                    'description' => '
                        Le Collectif des ateliers libres en arts visuels de Québec
                        rassemble des artistes de différents horizons et niveaux
                        d’expérience.

                        Il favorise les échanges, les activités artistiques,
                        la découverte des pratiques visuelles et le partage
                        des créations de ses membres.
                    ',

                    'website' => 'https://www.calavq.ca/',
                    'email' => null,
                    'phone' => null,

                    'address' => null,
                    'city' => 'Québec',
                    'region' => 'Capitale-Nationale',
                    'country' => 'Canada',

                    'categories' => [
                        'creation',
                        'culture',
                    ],

                    'is_featured' => false,
                ],

                // ---------------------------------------------------------
                // LES FOLIES PASSAGÈRES
                // ---------------------------------------------------------

                [
                    'name' => 'Les folies passagères',
                    'slug' => 'les-folies-passageres',
                    'subtitle' => 'Création artistique et édition indépendante',

                    'description' => '
                        Les folies passagères est un projet artistique et éditorial
                        indépendant fondé par l’illustratrice et autrice québécoise
                        Maude Bergeron.

                        Le projet rassemble créations visuelles, littérature,
                        illustrations, publications et éditions indépendantes.
                        Sa démarche éditoriale accorde une place importante
                        aux voix et aux représentations qui sortent des normes.
                    ',

                    'website' => 'https://lesfoliespassageres.com/',
                    'email' => null,
                    'phone' => null,

                    'address' => null,
                    'city' => null,
                    'region' => 'Québec',
                    'country' => 'Canada',

                    'categories' => [
                        'creation',
                        'publications',
                        'culture',
                    ],

                    'is_featured' => true,
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | 4. CRÉATION ET MISE À JOUR DES FICHES
            |--------------------------------------------------------------------------
            */

            foreach ($entries as $data) {

                $slugs = $data['categories'];

                unset($data['categories']);

                $entry = DirectoryEntry::updateOrCreate(
                    ['slug' => $data['slug']],
                    array_merge($data, [
                        'author_id' => null,
                        'status' => DirectoryEntry::STATUS_PUBLISHED,
                        'published_at' => now(),
                        'social_links' => [],
                    ])
                );

                /*
                 * Association des catégories.
                 */

                $ids = collect($slugs)
                    ->map(fn($slug) => $categoryIds->get($slug))
                    ->filter()
                    ->values()
                    ->all();

                $entry->categories()->sync($ids);
            }
        });

        $this->command->info('Le répertoire INDOCILE a été alimenté avec succès.');
        $this->command->info('4 catégories principales et 7 fiches ont été traitées.');
    }
}
