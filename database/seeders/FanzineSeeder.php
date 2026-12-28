<?php

namespace Database\Seeders;

use App\Models\Fanzine;
use App\Models\FanzineIssue;
use App\Models\FanzineContributor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FanzineSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::whereHas('role', function ($query) {
            $query->whereIn('slug', ['admin', 'editor']);
        })->first() ?? User::first();

        if (!$author) {
            throw new \RuntimeException(
                'Aucun utilisateur trouvé. Crée un compte administrateur avant de lancer FanzineSeeder.'
            );
        }

        DB::transaction(function () use ($author) {

            /*
            |--------------------------------------------------------------------------
            | Collaborateurs
            |--------------------------------------------------------------------------
            */

            $contributorsData = [
                [
                    'name' => 'Collectif Marge Noire',
                    'slug' => 'collectif-marge-noire',
                    'email' => 'contact@marge-noire.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Collectif indépendant consacré aux musiques bruyantes, aux cultures punk et aux scènes alternatives. Marge Noire documente les artistes qui refusent de rentrer dans le rang.',
                    'contributor_type' => 'collectif',
                    'is_active' => true,
                ],
                [
                    'name' => 'Camille Renaud',
                    'slug' => 'camille-renaud',
                    'email' => 'camille@indocile.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Rédactrice indépendante, passionnée de contre-culture, de photographie argentique et de publications artisanales.',
                    'contributor_type' => 'auteur',
                    'is_active' => true,
                ],
                [
                    'name' => 'Atelier Papier Libre',
                    'slug' => 'atelier-papier-libre',
                    'email' => 'atelier@papierlibre.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Petit atelier de création graphique spécialisé dans la sérigraphie, la photocopie, le collage et les publications DIY.',
                    'contributor_type' => 'collectif',
                    'is_active' => true,
                ],
                [
                    'name' => 'Alexandre Bérubé',
                    'slug' => 'alexandre-berube',
                    'email' => 'alexandre@indocile.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Photographe indépendant. Il documente les concerts, les lieux alternatifs et les gens qui font vivre les scènes locales.',
                    'contributor_type' => 'photographe',
                    'is_active' => true,
                ],
                [
                    'name' => 'Studio Fréquence',
                    'slug' => 'studio-frequence',
                    'email' => 'studio@frequence.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Collectif éditorial indépendant qui s\'intéresse à la musique émergente, aux artistes autoproduits et aux labels indépendants.',
                    'contributor_type' => 'collectif',
                    'is_active' => true,
                ],
                [
                    'name' => 'Mélanie Gagnon',
                    'slug' => 'melanie-gagnon',
                    'email' => 'melanie@indocile.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Illustratrice et autrice. Son travail explore les relations entre création, territoire, écologie et liberté individuelle.',
                    'contributor_type' => 'illustrateur',
                    'is_active' => true,
                ],
                [
                    'name' => 'Les Mauvaises Herbes',
                    'slug' => 'les-mauvaises-herbes',
                    'email' => 'bonjour@mauvaisesherbes.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Collectif de création et de réflexion autour de l\'écologie populaire, de l\'autonomie et des initiatives communautaires.',
                    'contributor_type' => 'collectif',
                    'is_active' => true,
                ],
                [
                    'name' => 'Nicolas Fortin',
                    'slug' => 'nicolas-fortin',
                    'email' => 'nicolas@indocile.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Auteur et chroniqueur indépendant. Il s\'intéresse aux mouvements culturels, à la liberté numérique et aux formes de résistance créative.',
                    'contributor_type' => 'auteur',
                    'is_active' => true,
                ],
                [
                    'name' => 'Studio Contre-Champ',
                    'slug' => 'studio-contre-champ',
                    'email' => 'studio@contrechamp.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Collectif photographique qui documente les espaces urbains, les lieux oubliés et les communautés indépendantes.',
                    'contributor_type' => 'collectif',
                    'is_active' => true,
                ],
                [
                    'name' => 'Éditions Bruit de Fond',
                    'slug' => 'editions-bruit-de-fond',
                    'email' => 'editions@bruitdefond.example',
                    'website' => null,
                    'avatar' => null,
                    'biography' => 'Microéditeur consacré aux textes courts, à la littérature marginale et aux voix qui trouvent rarement leur place dans les circuits traditionnels.',
                    'contributor_type' => 'éditeur',
                    'is_active' => true,
                ],
            ];

            $contributors = [];

            foreach ($contributorsData as $data) {
                $contributors[$data['slug']] = FanzineContributor::updateOrCreate(
                    ['slug' => $data['slug']],
                    $data
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Fanzines et numéros
            |--------------------------------------------------------------------------
            */

            $catalogue = [

                // 01 — MARGE NOIRE
                [
                    'name' => 'Marge Noire',
                    'slug' => 'marge-noire',
                    'subtitle' => 'La culture ne demande pas la permission.',
                    'description' => 'Marge Noire est une publication indépendante consacrée aux musiques punk, hardcore et alternatives. On y parle de concerts, de groupes autoproduits, de labels indépendants, de scènes locales et de tout ce qui existe en dehors des circuits commerciaux. Pas de vedettes fabriquées. Pas de classement inutile. Juste des gens qui créent et qui font du bruit.',
                    'publisher' => 'Collectif Marge Noire',
                    'website' => null,
                    'country' => 'Québec, Canada',
                    'language' => 'Français',
                    'cover_image' => null,
                    'cover_image_alt' => 'Couverture conceptuelle du fanzine Marge Noire',
                    'status' => Fanzine::STATUS_PUBLISHED,
                    'is_featured' => true,
                    'issues' => [
                        [
                            'title' => 'Le bruit est encore vivant',
                            'slug' => 'marge-noire-numero-001',
                            'issue_number' => 1,
                            'volume_number' => 1,
                            'description' => 'Un premier numéro consacré à la vitalité des scènes punk et hardcore indépendantes. Entrevues, découvertes musicales, autoproduction et culture DIY.',
                            'published_at' => '2025-09-15',
                            'page_count' => 36,
                            'contributors' => [
                                'collectif-marge-noire' => 'Éditeur',
                                'camille-renaud' => 'Rédactrice',
                                'alexandre-berube' => 'Photographe',
                            ],
                        ],
                        [
                            'title' => 'Personne ne nous attend',
                            'slug' => 'marge-noire-numero-002',
                            'issue_number' => 2,
                            'volume_number' => 1,
                            'description' => 'Un numéro sur les petites salles, les groupes qui tournent sans budget et les communautés qui construisent leur propre scène.',
                            'published_at' => '2026-02-10',
                            'page_count' => 42,
                            'contributors' => [
                                'collectif-marge-noire' => 'Éditeur',
                                'camille-renaud' => 'Rédactrice',
                                'alexandre-berube' => 'Photographe',
                            ],
                        ],
                    ],
                ],

                // 02 — PAPIER LIBRE
                [
                    'name' => 'Papier Libre',
                    'slug' => 'papier-libre',
                    'subtitle' => 'Photocopier. Découper. Publier.',
                    'description' => 'Papier Libre célèbre l\'édition artisanale, les fanzines faits à la main, les affiches photocopiées et les expérimentations graphiques. Cette publication explore le plaisir de créer sans permission, sans gros budget et sans chercher la perfection.',
                    'publisher' => 'Atelier Papier Libre',
                    'website' => null,
                    'country' => 'Montréal, Canada',
                    'language' => 'Français',
                    'cover_image' => null,
                    'cover_image_alt' => 'Couverture conceptuelle du fanzine Papier Libre',
                    'status' => Fanzine::STATUS_PUBLISHED,
                    'is_featured' => false,
                    'issues' => [
                        [
                            'title' => 'Le droit de faire soi-même',
                            'slug' => 'papier-libre-numero-001',
                            'issue_number' => 1,
                            'volume_number' => 1,
                            'description' => 'Un guide libre et expérimental sur les techniques de publication artisanale, le collage, la photocopie et la sérigraphie.',
                            'published_at' => '2025-11-01',
                            'page_count' => 28,
                            'contributors' => [
                                'atelier-papier-libre' => 'Direction artistique',
                                'melanie-gagnon' => 'Illustration',
                            ],
                        ],
                        [
                            'title' => 'L\'imperfection comme méthode',
                            'slug' => 'papier-libre-numero-002',
                            'issue_number' => 2,
                            'volume_number' => 1,
                            'description' => 'Un numéro consacré à l\'esthétique DIY, aux accidents graphiques et à la création spontanée.',
                            'published_at' => '2026-04-12',
                            'page_count' => 32,
                            'contributors' => [
                                'atelier-papier-libre' => 'Direction artistique',
                                'melanie-gagnon' => 'Illustration',
                                'camille-renaud' => 'Rédaction',
                            ],
                        ],
                    ],
                ],

                // 03 — FRÉQUENCE ZÉRO
                [
                    'name' => 'Fréquence Zéro',
                    'slug' => 'frequence-zero',
                    'subtitle' => 'Les sons qui échappent aux algorithmes.',
                    'description' => 'Fréquence Zéro s\'intéresse aux musiques émergentes, aux labels indépendants, aux artistes autoproduits et aux expériences sonores qui ne trouvent pas leur place dans les grandes plateformes. Une publication pour écouter autrement.',
                    'publisher' => 'Studio Fréquence',
                    'website' => null,
                    'country' => 'Québec, Canada',
                    'language' => 'Français',
                    'cover_image' => null,
                    'cover_image_alt' => 'Couverture conceptuelle du fanzine Fréquence Zéro',
                    'status' => Fanzine::STATUS_PUBLISHED,
                    'is_featured' => false,
                    'issues' => [
                        [
                            'title' => 'Sortir du signal',
                            'slug' => 'frequence-zero-numero-001',
                            'issue_number' => 1,
                            'volume_number' => 1,
                            'description' => 'Exploration des radios libres, des labels indépendants et des artistes qui expérimentent loin des formats habituels.',
                            'published_at' => '2025-12-05',
                            'page_count' => 40,
                            'contributors' => [
                                'studio-frequence' => 'Éditeur',
                                'camille-renaud' => 'Rédaction',
                            ],
                        ],
                        [
                            'title' => 'Musique sans mode d\'emploi',
                            'slug' => 'frequence-zero-numero-002',
                            'issue_number' => 2,
                            'volume_number' => 1,
                            'description' => 'Des rencontres avec des artistes indépendants qui produisent, enregistrent et distribuent leur musique à leur manière.',
                            'published_at' => '2026-06-20',
                            'page_count' => 44,
                            'contributors' => [
                                'studio-frequence' => 'Éditeur',
                                'alexandre-berube' => 'Photographe',
                            ],
                        ],
                    ],
                ],

                // 04 — LES MAUVAISES HERBES
                [
                    'name' => 'Les Mauvaises Herbes',
                    'slug' => 'les-mauvaises-herbes',
                    'subtitle' => 'Pousser là où on ne nous attend pas.',
                    'description' => 'Les Mauvaises Herbes est une publication indépendante qui aborde l\'écologie populaire, l\'autonomie, les initiatives citoyennes et les manières concrètes de transformer son environnement. Une approche accessible, critique et ancrée dans le quotidien.',
                    'publisher' => 'Collectif Les Mauvaises Herbes',
                    'website' => null,
                    'country' => 'Québec, Canada',
                    'language' => 'Français',
                    'cover_image' => null,
                    'cover_image_alt' => 'Couverture conceptuelle du fanzine Les Mauvaises Herbes',
                    'status' => Fanzine::STATUS_PUBLISHED,
                    'is_featured' => false,
                    'issues' => [
                        [
                            'title' => 'Cultiver la résistance',
                            'slug' => 'mauvaises-herbes-numero-001',
                            'issue_number' => 1,
                            'volume_number' => 1,
                            'description' => 'Jardins collectifs, entraide locale, récupération et initiatives écologiques à échelle humaine.',
                            'published_at' => '2026-01-18',
                            'page_count' => 30,
                            'contributors' => [
                                'les-mauvaises-herbes' => 'Éditeur',
                                'melanie-gagnon' => 'Illustration',
                            ],
                        ],
                        [
                            'title' => 'La liberté pousse partout',
                            'slug' => 'mauvaises-herbes-numero-002',
                            'issue_number' => 2,
                            'volume_number' => 1,
                            'description' => 'Des histoires de communautés qui développent leurs propres solutions, partagent leurs ressources et reprennent possession de leur territoire.',
                            'published_at' => '2026-08-14',
                            'page_count' => 34,
                            'contributors' => [
                                'les-mauvaises-herbes' => 'Éditeur',
                                'nicolas-fortin' => 'Rédaction',
                                'melanie-gagnon' => 'Illustration',
                            ],
                        ],
                    ],
                ],

                // 05 — CONTRE-CHAMP
                [
                    'name' => 'Contre-Champ',
                    'slug' => 'contre-champ',
                    'subtitle' => 'Regarder ailleurs. Voir autrement.',
                    'description' => 'Contre-Champ est un fanzine photographique consacré aux espaces urbains, aux lieux oubliés, aux scènes culturelles alternatives et aux gens qui occupent les marges. Chaque numéro propose un regard documentaire et personnel sur le territoire.',
                    'publisher' => 'Studio Contre-Champ',
                    'website' => null,
                    'country' => 'Montréal, Canada',
                    'language' => 'Français',
                    'cover_image' => null,
                    'cover_image_alt' => 'Couverture conceptuelle du fanzine Contre-Champ',
                    'status' => Fanzine::STATUS_PUBLISHED,
                    'is_featured' => false,
                    'issues' => [
                        [
                            'title' => 'Les endroits qu\'on oublie',
                            'slug' => 'contre-champ-numero-001',
                            'issue_number' => 1,
                            'volume_number' => 1,
                            'description' => 'Une série photographique sur les lieux abandonnés, les espaces de création spontanés et les traces laissées par les communautés.',
                            'published_at' => '2026-03-01',
                            'page_count' => 48,
                            'contributors' => [
                                'studio-contre-champ' => 'Éditeur',
                                'alexandre-berube' => 'Photographe',
                            ],
                        ],
                        [
                            'title' => 'La ville appartient à ceux qui la vivent',
                            'slug' => 'contre-champ-numero-002',
                            'issue_number' => 2,
                            'volume_number' => 1,
                            'description' => 'Un regard photographique sur les espaces publics, les lieux de rencontre et les communautés qui font vivre la ville.',
                            'published_at' => '2026-09-10',
                            'page_count' => 52,
                            'contributors' => [
                                'studio-contre-champ' => 'Éditeur',
                                'alexandre-berube' => 'Photographe',
                                'camille-renaud' => 'Rédaction',
                            ],
                        ],
                    ],
                ],

                // 06 — BRUIT DE FOND
                [
                    'name' => 'Bruit de Fond',
                    'slug' => 'bruit-de-fond',
                    'subtitle' => 'Des textes pour les voix qu\'on entend moins.',
                    'description' => 'Bruit de Fond est une publication littéraire indépendante qui accueille les textes courts, les essais personnels, les chroniques culturelles et les réflexions sur la création et la liberté. Un espace pour écrire autrement et publier sans attendre la permission.',
                    'publisher' => 'Éditions Bruit de Fond',
                    'website' => null,
                    'country' => 'Québec, Canada',
                    'language' => 'Français',
                    'cover_image' => null,
                    'cover_image_alt' => 'Couverture conceptuelle du fanzine Bruit de Fond',
                    'status' => Fanzine::STATUS_PUBLISHED,
                    'is_featured' => false,
                    'issues' => [
                        [
                            'title' => 'Écrire dans les marges',
                            'slug' => 'bruit-de-fond-numero-001',
                            'issue_number' => 1,
                            'volume_number' => 1,
                            'description' => 'Un premier recueil de textes indépendants sur la création, la marginalité, la culture et le besoin de prendre la parole.',
                            'published_at' => '2026-05-01',
                            'page_count' => 38,
                            'contributors' => [
                                'editions-bruit-de-fond' => 'Éditeur',
                                'nicolas-fortin' => 'Auteur',
                                'camille-renaud' => 'Autrice',
                            ],
                        ],
                        [
                            'title' => 'Ce qui reste quand le bruit tombe',
                            'slug' => 'bruit-de-fond-numero-002',
                            'issue_number' => 2,
                            'volume_number' => 1,
                            'description' => 'Des textes sur la mémoire, les choix, les ruptures, les recommencements et les petites formes de résistance du quotidien.',
                            'published_at' => '2026-10-15',
                            'page_count' => 40,
                            'contributors' => [
                                'editions-bruit-de-fond' => 'Éditeur',
                                'nicolas-fortin' => 'Auteur',
                                'melanie-gagnon' => 'Illustration',
                            ],
                        ],
                    ],
                ],
            ];

            /*
            |--------------------------------------------------------------------------
            | Création des fanzines et de leurs numéros
            |--------------------------------------------------------------------------
            */

            foreach ($catalogue as $data) {

                $issuesData = $data['issues'];
                unset($data['issues']);

                $data['author_id'] = $author->id;

                $fanzine = Fanzine::withTrashed()->updateOrCreate(
                    ['slug' => $data['slug']],
                    $data
                );

                if ($fanzine->trashed()) {
                    $fanzine->restore();
                }

                foreach ($issuesData as $issueData) {

                    $issueContributors = $issueData['contributors'];
                    unset($issueData['contributors']);

                    $issueData['fanzine_id'] = $fanzine->id;
                    $issueData['status'] = FanzineIssue::STATUS_PUBLISHED;
                    $issueData['cover_image'] = null;
                    $issueData['cover_image_alt'] = null;
                    $issueData['pdf_file'] = null;
                    $issueData['is_free'] = true;

                    $issue = FanzineIssue::withTrashed()->updateOrCreate(
                        [
                            'fanzine_id' => $fanzine->id,
                            'slug' => $issueData['slug'],
                        ],
                        $issueData
                    );

                    if ($issue->trashed()) {
                        $issue->restore();
                    }

                    foreach ($issueContributors as $contributorSlug => $role) {
                        if (isset($contributors[$contributorSlug])) {
                            $issue->contributors()->syncWithoutDetaching([
                                $contributors[$contributorSlug]->id => [
                                    'role' => $role,
                                ],
                            ]);
                        }
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Sélection du fanzine à la une
            |--------------------------------------------------------------------------
            */

            Fanzine::query()->update([
                'is_featured' => false,
            ]);

            Fanzine::where('slug', 'marge-noire')->update([
                'is_featured' => true,
            ]);
        });

        $this->command?->info('Catalogue INDOCILE créé : 6 fanzines, 12 numéros et 10 collaborateurs.');
    }
}
