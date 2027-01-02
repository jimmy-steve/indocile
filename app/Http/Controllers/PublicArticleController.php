<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class PublicArticleController extends Controller
{
    /**
     * Liste publique des articles.
     */
    public function index(): View
    {
        $articles = Article::query()
            ->published()
            ->with(['author', 'category', 'tags'])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->paginate(12);

        $totalArticles = Article::query()
            ->published()
            ->count();

        return view('pages.articles.index', compact(
            'articles',
            'totalArticles'
        ));
    }

    /**
     * Consultation publique d'un article.
     */
    public function show(Article $article): View
    {
        $article = Article::query()
            ->published()
            ->with(['author', 'category', 'tags'])
            ->whereKey($article->id)
            ->firstOrFail();

        $relatedArticles = Article::query()
            ->published()
            ->with(['author', 'category'])
            ->whereKeyNot($article->id)
            ->when(
                $article->category_id,
                fn($query) => $query->where(
                    'category_id',
                    $article->category_id
                )
            )
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('pages.articles.show', compact(
            'article',
            'relatedArticles'
        ));
    }
}
