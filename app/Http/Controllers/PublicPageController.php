<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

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
        return view('pages.fanzines');
    }

    public function repertoire(): View
    {
        return view('pages.repertoire');
    }

    public function communaute(): View
    {
        return view('pages.communaute');
    }


    public function search(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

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

        $results = collect();

        if ($query !== '') {
            $terms = collect(preg_split('/\s+/', mb_strtolower($query)))
                ->filter()
                ->values();

            $results = collect($pages)
                ->map(function ($page) use ($terms) {
                    $searchable = mb_strtolower(
                        $page['title'] . ' ' .
                            $page['description'] . ' ' .
                            $page['category'] . ' ' .
                            $page['keywords']
                    );

                    $score = $terms->sum(function ($term) use ($searchable, $page) {
                        if (str_contains(mb_strtolower($page['title']), $term)) {
                            return 3;
                        }

                        return str_contains($searchable, $term) ? 1 : 0;
                    });

                    $page['score'] = $score;

                    return $page;
                })
                ->filter(fn($page) => $page['score'] > 0)
                ->sortByDesc('score')
                ->values();
        }

        return view('pages.search', [
            'query' => $query,
            'results' => $results,
            'hasSearched' => $query !== '',
        ]);
    }
}
