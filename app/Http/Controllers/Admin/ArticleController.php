<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleRevision;
use App\Models\Category;
use App\Models\Media;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['author', 'category', 'tags'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $articles = $query->paginate(15)->withQueryString();
        $statuses = Article::statuses();
        $categories = Category::orderBy('name')->get();

        $statistics = [
            'total' => Article::count(),
            'published' => Article::where('status', Article::STATUS_PUBLISHED)->count(),
            'drafts' => Article::where('status', Article::STATUS_DRAFT)->count(),
            'archived' => Article::where('status', Article::STATUS_ARCHIVED)->count(),
        ];

        return view('admin.articles.index', compact(
            'articles',
            'categories',
            'statistics',
            'statuses'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $statuses = Article::statuses();

        $mediaLibrary = $this->availableImages();

        $selectedFeaturedMedia = null;

        return view('admin.articles.create', compact(
            'categories',
            'tags',
            'statuses',
            'mediaLibrary',
            'selectedFeaturedMedia'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateArticle($request);

        $validated['author_id'] = auth()->id();
        $validated['slug'] = $this->makeSlug(
            $validated['slug'] ?? $validated['title']
        );

        $tagIds = $validated['tags'] ?? [];
        $selectedMediaId = $validated['selected_media_id'] ?? null;

        unset($validated['tags'], $validated['selected_media_id']);

        $this->setPublicationDates($validated);

        $article = DB::transaction(function () use (
            $validated,
            $tagIds,
            $selectedMediaId,
            $request
        ) {
            $article = Article::create($validated);

            $article->tags()->sync($tagIds);

            if ($selectedMediaId) {
                $this->attachFeaturedMedia(
                    $article,
                    (int) $selectedMediaId,
                    $request->input('featured_image_alt')
                );
            }

            ArticleRevision::create([
                'article_id' => $article->id,
                'user_id' => auth()->id(),
                'title' => $article->title,
                'excerpt' => $article->excerpt,
                'body' => $article->body,
                'change_summary' => 'Création de l’article',
            ]);

            return $article;
        });

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('success', 'Article créé avec succès.');
    }

    public function show(Article $article)
    {
        $article->load([
            'author',
            'category',
            'tags',
            'revisions.user',
            'media',
        ]);

        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $article->load(['tags', 'media']);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $statuses = Article::statuses();

        $mediaLibrary = $this->availableImages();

        $selectedFeaturedMedia = $article
            ->mediaCollection('featured')
            ->first();

        return view('admin.articles.edit', compact(
            'article',
            'categories',
            'tags',
            'statuses',
            'mediaLibrary',
            'selectedFeaturedMedia'
        ));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $this->validateArticle($request, $article);

        $validated['slug'] = $this->makeSlug(
            $validated['slug'] ?? $validated['title'],
            $article->id
        );

        $tagIds = $validated['tags'] ?? [];
        $selectedMediaId = $validated['selected_media_id'] ?? null;
        $removeFeaturedMedia = $request->boolean('remove_featured_media');

        unset($validated['tags'], $validated['selected_media_id']);

        $this->setPublicationDates($validated, $article);

        DB::transaction(function () use (
            $article,
            $validated,
            $tagIds,
            $selectedMediaId,
            $removeFeaturedMedia,
            $request
        ) {
            $hasChanged = collect([
                'title',
                'excerpt',
                'body',
            ])->contains(function ($field) use ($article, $validated) {
                return ($validated[$field] ?? null) !== $article->{$field};
            });

            if ($hasChanged) {
                ArticleRevision::create([
                    'article_id' => $article->id,
                    'user_id' => auth()->id(),
                    'title' => $article->title,
                    'excerpt' => $article->excerpt,
                    'body' => $article->body,
                    'change_summary' => 'Version précédente avant modification',
                ]);
            }

            $article->update($validated);
            $article->tags()->sync($tagIds);

            if ($selectedMediaId) {
                $this->attachFeaturedMedia(
                    $article,
                    (int) $selectedMediaId,
                    $request->input('featured_image_alt')
                );
            } elseif ($removeFeaturedMedia) {
                $this->detachFeaturedMedia($article);
            }
        });

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('success', 'Article mis à jour.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Article déplacé dans les éléments supprimés.');
    }

    /**
     * Images actives disponibles dans la médiathèque.
     */
    private function availableImages()
    {
        return Media::query()
            ->where('is_archived', false)
            ->where('mime_type', 'like', 'image/%')
            ->latest()
            ->limit(100)
            ->get();
    }

    /**
     * Associe une image à l'article dans la collection featured.
     * Le fichier original reste dans la médiathèque.
     */
    private function attachFeaturedMedia(
        Article $article,
        int $mediaId,
        ?string $altText = null
    ): void {
        $media = Media::query()
            ->whereKey($mediaId)
            ->where('is_archived', false)
            ->firstOrFail();

        $this->detachFeaturedMedia($article);

        $article->update([
            'featured_image' => $media->path,
            'featured_image_alt' => $altText ?: $media->alt_text,
        ]);

        $article->media()->attach($media->id, [
            'collection_name' => 'featured',
            'sort_order' => 0,
            'alt_text_override' => $altText,
            'is_featured' => true,
        ]);
    }

    /**
     * Retire uniquement l'association de l'image principale.
     * Ne supprime jamais le fichier de la médiathèque.
     */
    private function detachFeaturedMedia(Article $article): void
    {
        DB::table('mediables')
            ->where('mediable_type', $article->getMorphClass())
            ->where('mediable_id', $article->id)
            ->where('collection_name', 'featured')
            ->delete();

        $article->update([
            'featured_image' => null,
            'featured_image_alt' => null,
        ]);
    }

    private function validateArticle(
        Request $request,
        ?Article $article = null
    ): array {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('articles', 'slug')->ignore($article?->id),
            ],

            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string'],

            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],

            'status' => [
                'required',
                Rule::in(array_keys(Article::statuses())),
            ],

            'scheduled_at' => ['nullable', 'date'],
            'published_at' => ['nullable', 'date'],

            'featured_image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],

            'selected_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id'),
            ],

            'remove_featured_media' => [
                'nullable',
                'boolean',
            ],

            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],

            'is_featured' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],

            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);
    }

    private function makeSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while (
            Article::withTrashed()
            ->where('slug', $slug)
            ->when(
                $ignoreId,
                fn($q) => $q->where('id', '!=', $ignoreId)
            )
            ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function setPublicationDates(
        array &$data,
        ?Article $article = null
    ): void {
        if ($data['status'] === Article::STATUS_PUBLISHED) {
            $data['published_at'] = $data['published_at']
                ?? $article?->published_at
                ?? now();

            $data['scheduled_at'] = null;
        }

        if ($data['status'] === Article::STATUS_SCHEDULED) {
            $data['published_at'] = null;
        }

        if (in_array($data['status'], [
            Article::STATUS_DRAFT,
            Article::STATUS_REVIEW,
            Article::STATUS_ARCHIVED,
        ], true)) {
            $data['published_at'] = null;
            $data['scheduled_at'] = null;
        }

        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        $data['allow_comments'] = (bool) ($data['allow_comments'] ?? false);
    }
}
