<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Fanzine;
use App\Models\FanzineIssue;
use Illuminate\Support\Facades\Storage;
use App\Models\Article;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Track;
use App\Models\RecordLabel;
use App\Models\DirectoryEntry;
use App\Models\Event;
use App\Models\CommunityPost;
use Illuminate\Support\Str;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function culture(): View
    {
        return view('pages.culture');
    }

    public function musique(): View
    {
        return view('pages.musique');
    }

    public function artistes(): View
    {
        return view('pages.artistes');
    }

    public function fanzines(): View
    {
        $fanzines = Fanzine::query()
            ->published()
            ->with([
                'publishedIssues' => function ($query) {
                    $query->orderByDesc('published_at');
                },
            ])
            ->withCount('publishedIssues')
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        $totalFanzines = $fanzines->count();

        $totalIssues = $fanzines->sum('published_issues_count');

        $latestIssues = $fanzines
            ->flatMap(function ($fanzine) {
                return $fanzine->publishedIssues->map(function ($issue) use ($fanzine) {
                    $issue->setRelation('fanzine', $fanzine);

                    return $issue;
                });
            })
            ->sortByDesc('published_at')
            ->take(6)
            ->values();

        return view('pages.fanzines', compact(
            'fanzines',
            'latestIssues',
            'totalFanzines',
            'totalIssues'
        ));
    }

    public function repertoire(): View
    {
        return view('pages.repertoire');
    }

    public function communaute(): View
    {
        return view('pages.communaute');
    }


    // public function search(Request $request): View
    // {
    //     $query = trim((string) $request->query('q', ''));

    //     $pages = [
    //         [
    //             'title' => 'Culture indépendante',
    //             'description' => 'Des idées, des mouvements et des voix qui refusent de rentrer dans le rang.',
    //             'url' => route('culture'),
    //             'category' => 'CULTURE',
    //             'icon' => 'bi-megaphone',
    //             'keywords' => 'culture indépendante alternative mouvement liberté société idées',
    //         ],
    //         [
    //             'title' => 'Musique underground',
    //             'description' => 'Punk, rock, alternatif, indépendant. Du son qui ne demande pas la permission.',
    //             'url' => route('musique'),
    //             'category' => 'MUSIQUE',
    //             'icon' => 'bi-vinyl',
    //             'keywords' => 'musique punk rock alternatif underground groupes albums concerts',
    //         ],
    //         [
    //             'title' => 'Artistes indépendants',
    //             'description' => 'Découvrez les créateurs, les artistes et les esprits qui font les choses autrement.',
    //             'url' => route('artistes'),
    //             'category' => 'ARTISTES',
    //             'icon' => 'bi-brush',
    //             'keywords' => 'artistes création illustration photographie peinture dessin créateurs',
    //         ],
    //         [
    //             'title' => 'Fanzines et publications',
    //             'description' => 'Des publications libres, des idées imprimées et des histoires sans filtre.',
    //             'url' => route('fanzines'),
    //             'category' => 'FANZINES',
    //             'icon' => 'bi-journal-richtext',
    //             'keywords' => 'fanzine magazine publication zine édition écriture diy papier',
    //         ],
    //         [
    //             'title' => 'Répertoire indépendant',
    //             'description' => 'Un espace pour découvrir des ressources, des initiatives et des projets indépendants.',
    //             'url' => route('repertoire'),
    //             'category' => 'RÉPERTOIRE',
    //             'icon' => 'bi-collection',
    //             'keywords' => 'répertoire ressources organisations projets initiatives indépendants',
    //         ],
    //         [
    //             'title' => 'Communauté INDOCILE',
    //             'description' => 'Un lieu de rencontre pour les gens qui veulent échanger et faire du bruit ensemble.',
    //             'url' => route('communaute'),
    //             'category' => 'COMMUNAUTÉ',
    //             'icon' => 'bi-people',
    //             'keywords' => 'communauté discussion membres échange forum rencontre collectif',
    //         ],
    //     ];

    //     $results = collect();

    //     if ($query !== '') {
    //         $terms = collect(preg_split('/\s+/', mb_strtolower($query)))
    //             ->filter()
    //             ->values();

    //         $results = collect($pages)
    //             ->map(function ($page) use ($terms) {
    //                 $searchable = mb_strtolower(
    //                     $page['title'] . ' ' .
    //                         $page['description'] . ' ' .
    //                         $page['category'] . ' ' .
    //                         $page['keywords']
    //                 );

    //                 $score = $terms->sum(function ($term) use ($searchable, $page) {
    //                     if (str_contains(mb_strtolower($page['title']), $term)) {
    //                         return 3;
    //                     }

    //                     return str_contains($searchable, $term) ? 1 : 0;
    //                 });

    //                 $page['score'] = $score;

    //                 return $page;
    //             })
    //             ->filter(fn($page) => $page['score'] > 0)
    //             ->sortByDesc('score')
    //             ->values();
    //     }

    //     return view('pages.search', [
    //         'query' => $query,
    //         'results' => $results,
    //         'hasSearched' => $query !== '',
    //     ]);
    // }

    /**
     * PAGE PUBLIQUE — FICHE D'UN FANZINE
     */
    public function showFanzine(Fanzine $fanzine): View
    {
        $fanzine = Fanzine::query()
            ->published()
            ->whereKey($fanzine->id)
            ->with([
                'author',
                'media',
                'publishedIssues' => function ($query) {
                    $query
                        ->with(['media', 'contributors'])
                        ->orderByDesc('published_at');
                },
            ])
            ->withCount('publishedIssues')
            ->firstOrFail();

        return view('pages.fanzines.show', compact('fanzine'));
    }


    /**
     * PAGE PUBLIQUE — CONSULTATION D'UN NUMÉRO
     */
    public function showFanzineIssue(
        Fanzine $fanzine,
        FanzineIssue $issue
    ): View {
        $fanzine = Fanzine::query()
            ->published()
            ->whereKey($fanzine->id)
            ->with('media')
            ->firstOrFail();

        $issue = FanzineIssue::query()
            ->published()
            ->where('fanzine_id', $fanzine->id)
            ->whereKey($issue->id)
            ->with([
                'fanzine',
                'contributors',
                'media',
            ])
            ->firstOrFail();

        $otherIssues = $fanzine->publishedIssues()
            ->where('id', '!=', $issue->id)
            ->with('media')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $allIssues = $fanzine->publishedIssues()
            ->orderBy('published_at')
            ->orderBy('id')
            ->get();

        $currentIndex = $allIssues->search(
            fn($item) => $item->id === $issue->id
        );

        $previousIssue = $currentIndex !== false && $currentIndex > 0
            ? $allIssues[$currentIndex - 1]
            : null;

        $nextIssue = $currentIndex !== false
            && $currentIndex < $allIssues->count() - 1
            ? $allIssues[$currentIndex + 1]
            : null;

        $pdfUrl = filled($issue->pdf_file)
            && Storage::disk('public')->exists($issue->pdf_file)
            ? Storage::disk('public')->url($issue->pdf_file)
            : null;

        return view('pages.fanzines.issue', compact(
            'fanzine',
            'issue',
            'otherIssues',
            'previousIssue',
            'nextIssue',
            'pdfUrl'
        ));
    }

    public function search(Request $request): View
    {
        /*
    |--------------------------------------------------------------------------
    | PARAMÈTRES DE RECHERCHE
    |--------------------------------------------------------------------------
    */

        $query = trim((string) $request->query('q', ''));

        // Évite les recherches démesurées.
        $query = mb_substr($query, 0, 100);

        $terms = collect(preg_split('/\s+/u', mb_strtolower($query)))
            ->filter()
            ->unique()
            ->values();

        $results = collect();

        /*
    |--------------------------------------------------------------------------
    | CONSTRUCTION DES REQUÊTES
    |--------------------------------------------------------------------------
    |
    | Chaque mot doit être présent dans au moins un des champs recherchés.
    | Les différents champs sont reliés par OR.
    | Les différents mots sont reliés par AND.
    |
    */

        $buildSearch = function (
            string $model,
            array $fields,
            ?callable $relatedSearch = null
        ) use ($terms) {
            $builder = $model::query();

            foreach ($terms as $term) {
                $builder->where(function ($subQuery) use (
                    $fields,
                    $relatedSearch,
                    $term
                ) {
                    foreach ($fields as $field) {
                        $subQuery->orWhere(
                            $field,
                            'like',
                            '%' . $term . '%'
                        );
                    }

                    if ($relatedSearch) {
                        $relatedSearch($subQuery, $term);
                    }
                });
            }

            return $builder;
        };

        /*
    |--------------------------------------------------------------------------
    | AJOUT DES RÉSULTATS
    |--------------------------------------------------------------------------
    */

        $addResults = function (
            $records,
            string $category,
            string $icon,
            callable $urlCallback,
            callable $descriptionCallback,
            callable $titleCallback
        ) use (&$results, $terms) {
            foreach ($records as $record) {
                $title = (string) $titleCallback($record);

                $description = trim(strip_tags(
                    (string) $descriptionCallback($record)
                ));

                $searchable = mb_strtolower($title . ' ' . $description);

                $score = 0;

                foreach ($terms as $term) {
                    if (mb_stripos($title, $term) !== false) {
                        $score += 5;
                    } elseif (mb_stripos($searchable, $term) !== false) {
                        $score += 2;
                    } else {
                        // Le résultat peut avoir été trouvé dans une relation.
                        $score += 1;
                    }
                }

                $results->push([
                    'title' => $title,
                    'description' => Str::limit(
                        $description ?: 'Consulte cette ressource sur INDOCILE.',
                        220
                    ),
                    'url' => $urlCallback($record),
                    'category' => $category,
                    'icon' => $icon,
                    'score' => $score,
                ]);
            }
        };

        /*
    |--------------------------------------------------------------------------
    | RECHERCHE DES CONTENUS
    |--------------------------------------------------------------------------
    */

        if ($terms->isNotEmpty()) {

            /*
        |--------------------------------------------------------------------------
        | 1. ARTICLES
        |--------------------------------------------------------------------------
        */

            $articles = $buildSearch(
                Article::class,
                [
                    'title',
                    'subtitle',
                    'excerpt',
                    'body',
                    'seo_title',
                    'seo_description',
                ],
                function ($subQuery, $term) {
                    $subQuery
                        ->orWhereHas('category', function ($categoryQuery) use ($term) {
                            $categoryQuery->where('name', 'like', "%{$term}%");
                        })
                        ->orWhereHas('tags', function ($tagQuery) use ($term) {
                            $tagQuery->where('name', 'like', "%{$term}%");
                        });
                }
            )
                ->published()
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->limit(15)
                ->get();

            $addResults(
                $articles,
                'ARTICLE',
                'bi-newspaper',
                fn($article) => route('culture'),
                fn($article) => $article->excerpt
                    ?: $article->subtitle
                    ?: Str::limit(strip_tags($article->body), 220),
                fn($article) => $article->title
            );

            /*
        |--------------------------------------------------------------------------
        | 2. ARTISTES
        |--------------------------------------------------------------------------
        */

            $artists = $buildSearch(
                Artist::class,
                [
                    'name',
                    'subtitle',
                    'biography',
                    'city',
                    'region',
                    'country',
                    'genres',
                ],
                function ($subQuery, $term) {
                    $subQuery
                        ->orWhereHas('genresRelation', function ($genreQuery) use ($term) {
                            $genreQuery->where('name', 'like', "%{$term}%");
                        })
                        ->orWhereHas('albums', function ($albumQuery) use ($term) {
                            $albumQuery
                                ->published()
                                ->where('title', 'like', "%{$term}%");
                        });
                }
            )
                ->published()
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(15)
                ->get();

            $addResults(
                $artists,
                'ARTISTE',
                'bi-person-badge',
                fn($artist) => route('artistes'),
                fn($artist) => $artist->subtitle
                    ?: $artist->biography
                    ?: trim(implode(', ', array_filter([
                        $artist->city,
                        $artist->region,
                        $artist->country,
                    ]))),
                fn($artist) => $artist->name
            );

            /*
        |--------------------------------------------------------------------------
        | 3. ALBUMS
        |--------------------------------------------------------------------------
        */

            $albums = $buildSearch(
                Album::class,
                [
                    'title',
                    'subtitle',
                    'description',
                    'catalog_number',
                    'format',
                    'type',
                ],
                function ($subQuery, $term) {
                    $subQuery
                        ->orWhereHas('artists', function ($artistQuery) use ($term) {
                            $artistQuery->published()
                                ->where('name', 'like', "%{$term}%");
                        })
                        ->orWhereHas('genres', function ($genreQuery) use ($term) {
                            $genreQuery->where('name', 'like', "%{$term}%");
                        })
                        ->orWhereHas('recordLabel', function ($labelQuery) use ($term) {
                            $labelQuery->where('name', 'like', "%{$term}%");
                        });
                }
            )
                ->published()
                ->with(['primaryArtists', 'recordLabel'])
                ->orderByDesc('is_featured')
                ->orderByDesc('release_date')
                ->limit(15)
                ->get();

            $addResults(
                $albums,
                'ALBUM / MUSIQUE',
                'bi-vinyl',
                fn($album) => route('musique'),
                fn($album) => implode(' · ', array_filter([
                    $album->subtitle,
                    $album->primaryArtists->pluck('name')->implode(', '),
                    $album->recordLabel?->name,
                    $album->description,
                ])),
                fn($album) => $album->title
            );

            /*
        |--------------------------------------------------------------------------
        | 4. PISTES MUSICALES
        |--------------------------------------------------------------------------
        */

            $tracks = $buildSearch(
                Track::class,
                [
                    'title',
                    'description',
                    'isrc',
                ],
                function ($subQuery, $term) {
                    $subQuery
                        ->orWhereHas('album', function ($albumQuery) use ($term) {
                            $albumQuery
                                ->published()
                                ->where(function ($albumSearch) use ($term) {
                                    $albumSearch
                                        ->where('title', 'like', "%{$term}%")
                                        ->orWhereHas('artists', function ($artistQuery) use ($term) {
                                            $artistQuery
                                                ->where('name', 'like', "%{$term}%");
                                        });
                                });
                        })
                        ->orWhereHas('artists', function ($artistQuery) use ($term) {
                            $artistQuery->published()
                                ->where('name', 'like', "%{$term}%");
                        });
                }
            )
                ->whereHas('album', function ($albumQuery) {
                    $albumQuery->published();
                })
                ->with(['album', 'artists'])
                ->limit(15)
                ->get();

            $addResults(
                $tracks,
                'PISTE MUSICALE',
                'bi-music-note-beamed',
                fn($track) => route('musique'),
                fn($track) => implode(' · ', array_filter([
                    $track->artists->pluck('name')->implode(', '),
                    $track->album?->title,
                    $track->description,
                ])),
                fn($track) => $track->title
            );

            /*
        |--------------------------------------------------------------------------
        | 5. MAISONS DE DISQUES
        |--------------------------------------------------------------------------
        */

            $labels = $buildSearch(
                RecordLabel::class,
                [
                    'name',
                    'description',
                    'city',
                    'region',
                    'country',
                ]
            )
                ->published()
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(15)
                ->get();

            $addResults(
                $labels,
                'MAISON DE DISQUES',
                'bi-disc',
                fn($label) => route('musique'),
                fn($label) => implode(' · ', array_filter([
                    $label->description,
                    $label->city,
                    $label->region,
                    $label->country,
                ])),
                fn($label) => $label->name
            );

            /*
        |--------------------------------------------------------------------------
        | 6. FANZINES
        |--------------------------------------------------------------------------
        */

            $fanzines = $buildSearch(
                Fanzine::class,
                [
                    'name',
                    'subtitle',
                    'description',
                    'publisher',
                    'country',
                    'language',
                ]
            )
                ->published()
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(15)
                ->get();

            $addResults(
                $fanzines,
                'FANZINE',
                'bi-journal-richtext',
                fn($fanzine) => route('fanzines.show', $fanzine),
                fn($fanzine) => implode(' · ', array_filter([
                    $fanzine->subtitle,
                    $fanzine->publisher,
                    $fanzine->description,
                    $fanzine->country,
                ])),
                fn($fanzine) => $fanzine->name
            );

            /*
        |--------------------------------------------------------------------------
        | 7. NUMÉROS DE FANZINES
        |--------------------------------------------------------------------------
        */

            $issues = $buildSearch(
                FanzineIssue::class,
                [
                    'title',
                    'description',
                    'slug',
                ],
                function ($subQuery, $term) {
                    $subQuery->orWhereHas('fanzine', function ($fanzineQuery) use ($term) {
                        $fanzineQuery
                            ->published()
                            ->where(function ($fanzineSearch) use ($term) {
                                $fanzineSearch
                                    ->where('name', 'like', "%{$term}%")
                                    ->orWhere('publisher', 'like', "%{$term}%");
                            });
                    });
                }
            )
                ->published()
                ->whereHas('fanzine', function ($fanzineQuery) {
                    $fanzineQuery->published();
                })
                ->with('fanzine')
                ->orderByDesc('published_at')
                ->limit(15)
                ->get();

            $addResults(
                $issues,
                'NUMÉRO DE FANZINE',
                'bi-file-earmark-pdf',
                fn($issue) => route('fanzines.issues.show', [
                    'fanzine' => $issue->fanzine,
                    'issue' => $issue,
                ]),
                fn($issue) => implode(' · ', array_filter([
                    $issue->fanzine?->name,
                    $issue->description,
                    $issue->issue_number ? 'Numéro ' . $issue->issue_number : null,
                ])),
                fn($issue) => $issue->title
            );

            /*
        |--------------------------------------------------------------------------
        | 8. RÉPERTOIRE INDÉPENDANT
        |--------------------------------------------------------------------------
        */

            $directory = $buildSearch(
                DirectoryEntry::class,
                [
                    'name',
                    'subtitle',
                    'description',
                    'city',
                    'region',
                    'country',
                    'address',
                ],
                function ($subQuery, $term) {
                    $subQuery->orWhereHas('categories', function ($categoryQuery) use ($term) {
                        $categoryQuery->where('name', 'like', "%{$term}%");
                    });
                }
            )
                ->published()
                ->orderByDesc('is_featured')
                ->orderBy('name')
                ->limit(15)
                ->get();

            $addResults(
                $directory,
                'RÉPERTOIRE',
                'bi-collection',
                fn($entry) => route('repertoire'),
                fn($entry) => implode(' · ', array_filter([
                    $entry->subtitle,
                    $entry->description,
                    $entry->city,
                    $entry->region,
                    $entry->country,
                ])),
                fn($entry) => $entry->name
            );

            /*
        |--------------------------------------------------------------------------
        | 9. ÉVÉNEMENTS
        |--------------------------------------------------------------------------
        */

            $events = $buildSearch(
                Event::class,
                [
                    'name',
                    'subtitle',
                    'description',
                    'venue_name',
                    'venue_address',
                    'city',
                    'region',
                    'country',
                ],
                function ($subQuery, $term) {
                    $subQuery
                        ->orWhereHas('categories', function ($categoryQuery) use ($term) {
                            $categoryQuery->where('name', 'like', "%{$term}%");
                        })
                        ->orWhereHas('artists', function ($artistQuery) use ($term) {
                            $artistQuery->published()
                                ->where('name', 'like', "%{$term}%");
                        });
                }
            )
                ->published()
                ->orderByDesc('is_featured')
                ->orderByDesc('starts_at')
                ->limit(15)
                ->get();

            $addResults(
                $events,
                'ÉVÉNEMENT',
                'bi-calendar-event',
                fn($event) => route('repertoire'),
                fn($event) => implode(' · ', array_filter([
                    $event->subtitle,
                    $event->venue_name,
                    $event->city,
                    $event->description,
                ])),
                fn($event) => $event->name
            );

            /*
        |--------------------------------------------------------------------------
        | 10. PUBLICATIONS COMMUNAUTAIRES
        |--------------------------------------------------------------------------
        */

            $posts = $buildSearch(
                CommunityPost::class,
                [
                    'title',
                    'body',
                ]
            )
                ->published()
                ->with(['user', 'room'])
                ->latest()
                ->limit(15)
                ->get();

            $addResults(
                $posts,
                'COMMUNAUTÉ',
                'bi-people',
                fn($post) => route('communaute.posts.show', $post),
                fn($post) => implode(' · ', array_filter([
                    $post->room?->name,
                    $post->user?->name ? 'Par ' . $post->user->name : null,
                    $post->body,
                ])),
                fn($post) => $post->title ?: 'Publication communautaire'
            );

            /*
        |--------------------------------------------------------------------------
        | 11. PAGES PRINCIPALES
        |--------------------------------------------------------------------------
        */

            $pages = [
                [
                    'title' => 'Culture indépendante',
                    'description' => 'Des idées, des mouvements et des voix qui refusent de rentrer dans le rang.',
                    'url' => route('culture'),
                    'category' => 'CULTURE',
                    'icon' => 'bi-megaphone',
                    'keywords' => 'culture indépendante alternative mouvement liberté société idées',
                ],
                [
                    'title' => 'Musique underground',
                    'description' => 'Punk, rock, alternatif, indépendant. Du son qui ne demande pas la permission.',
                    'url' => route('musique'),
                    'category' => 'MUSIQUE',
                    'icon' => 'bi-vinyl',
                    'keywords' => 'musique punk rock alternatif underground groupes albums concerts',
                ],
                [
                    'title' => 'Artistes indépendants',
                    'description' => 'Découvrez les créateurs, les artistes et les esprits qui font les choses autrement.',
                    'url' => route('artistes'),
                    'category' => 'ARTISTES',
                    'icon' => 'bi-brush',
                    'keywords' => 'artistes création illustration photographie peinture dessin créateurs',
                ],
                [
                    'title' => 'Fanzines et publications',
                    'description' => 'Des publications libres, des idées imprimées et des histoires sans filtre.',
                    'url' => route('fanzines'),
                    'category' => 'FANZINES',
                    'icon' => 'bi-journal-richtext',
                    'keywords' => 'fanzine magazine publication zine édition écriture diy papier',
                ],
                [
                    'title' => 'Répertoire indépendant',
                    'description' => 'Un espace pour découvrir des ressources, des initiatives et des projets indépendants.',
                    'url' => route('repertoire'),
                    'category' => 'RÉPERTOIRE',
                    'icon' => 'bi-collection',
                    'keywords' => 'répertoire ressources organisations projets initiatives indépendants',
                ],
                [
                    'title' => 'Communauté INDOCILE',
                    'description' => 'Un lieu de rencontre pour les gens qui veulent échanger et faire du bruit ensemble.',
                    'url' => route('communaute'),
                    'category' => 'COMMUNAUTÉ',
                    'icon' => 'bi-people',
                    'keywords' => 'communauté discussion membres échange forum rencontre collectif',
                ],
            ];

            foreach ($pages as $page) {
                $searchable = mb_strtolower(
                    $page['title'] . ' ' .
                        $page['description'] . ' ' .
                        $page['category'] . ' ' .
                        $page['keywords']
                );

                $score = 0;

                foreach ($terms as $term) {
                    if (mb_stripos($searchable, $term) !== false) {
                        $score += 2;
                    }
                }

                if ($score > 0) {
                    $results->push([
                        'title' => $page['title'],
                        'description' => $page['description'],
                        'url' => $page['url'],
                        'category' => $page['category'],
                        'icon' => $page['icon'],
                        'score' => $score,
                    ]);
                }
            }
        }

        /*
    |--------------------------------------------------------------------------
    | CLASSEMENT FINAL
    |--------------------------------------------------------------------------
    */

        $results = $results
            ->sortByDesc('score')
            ->take(100)
            ->values();

        return view('pages.search', [
            'query' => $query,
            'results' => $results,
            'hasSearched' => $query !== '',
        ]);
    }
}
