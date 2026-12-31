<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\RecordLabel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AlbumController extends Controller
{
    private function types(): array
    {
        return [
            'album' => 'Album',
            'ep' => 'EP',
            'single' => 'Single',
            'compilation' => 'Compilation',
            'live' => 'Enregistrement live',
            'demo' => 'Démo',
        ];
    }

    private function statuses(): array
    {
        return [
            'draft' => 'Brouillon',
            'published' => 'Publié',
            'archived' => 'Archivé',
        ];
    }

    /**
     * Liste des albums.
     */
    public function index(Request $request)
    {
        $query = Album::query()
            ->with(['recordLabel', 'author'])
            ->withCount(['artists', 'tracks']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('catalog_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', $request->featured === '1');
        }

        $albums = $query
            ->orderByDesc('is_featured')
            ->orderByDesc('release_date')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Album::count(),
            'published' => Album::where('status', 'published')->count(),
            'draft' => Album::where('status', 'draft')->count(),
            'featured' => Album::where('is_featured', true)->count(),
        ];

        return view('admin.albums.index', [
            'albums' => $albums,
            'stats' => $stats,
            'types' => $this->types(),
            'statuses' => $this->statuses(),
        ]);
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        return view('admin.albums.create', $this->formData());
    }

    /**
     * Enregistrement d'un album.
     */
    public function store(Request $request)
    {
        $validated = $this->validateAlbum($request);

        $artistIds = $validated['artist_ids'] ?? [];
        $genreIds = $validated['genre_ids'] ?? [];

        unset($validated['artist_ids'], $validated['genre_ids']);

        $validated['author_id'] = $request->user()->id;
        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['title']
        );

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('albums', 'public');
        }

        DB::transaction(function () use ($validated, $artistIds, $genreIds) {
            $album = Album::create($validated);

            $this->syncRelations($album, $artistIds, $genreIds);
        });

        return redirect()
            ->route('admin.albums.index')
            ->with('success', 'L’album a été créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Album $album)
    {
        $album->load(['artists', 'genres', 'recordLabel']);

        return view('admin.albums.edit', array_merge(
            ['album' => $album],
            $this->formData()
        ));
    }

    /**
     * Mise à jour d'un album.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $this->validateAlbum($request, $album);

        $artistIds = $validated['artist_ids'] ?? [];
        $genreIds = $validated['genre_ids'] ?? [];

        unset($validated['artist_ids'], $validated['genre_ids']);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['title'],
            $album->id
        );

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = $album->published_at ?? now();
        }

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image) {
                Storage::disk('public')->delete($album->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('albums', 'public');
        }

        DB::transaction(function () use ($album, $validated, $artistIds, $genreIds) {
            $album->update($validated);

            $this->syncRelations($album, $artistIds, $genreIds);
        });

        return redirect()
            ->route('admin.albums.index')
            ->with('success', 'L’album a été mis à jour.');
    }

    /**
     * Suppression d'un album.
     */
    public function destroy(Album $album)
    {
        if ($album->cover_image) {
            Storage::disk('public')->delete($album->cover_image);
        }

        $album->delete();

        return redirect()
            ->route('admin.albums.index')
            ->with('success', 'L’album a été supprimé.');
    }

    /**
     * Données utilisées dans les formulaires.
     */
    private function formData(): array
    {
        return [
            'artists' => Artist::where('status', 'published')
                ->orderBy('name')
                ->get(),

            'genres' => Genre::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'recordLabels' => RecordLabel::where('status', 'published')
                ->orderBy('name')
                ->get(),

            'types' => $this->types(),
            'statuses' => $this->statuses(),
        ];
    }

    /**
     * Validation des données.
     */
    private function validateAlbum(Request $request, ?Album $album = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('albums', 'slug')->ignore($album?->id),
            ],

            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'type' => [
                'required',
                Rule::in(array_keys($this->types())),
            ],

            'release_date' => ['nullable', 'date'],
            'catalog_number' => ['nullable', 'string', 'max:100'],
            'format' => ['nullable', 'string', 'max:100'],

            'record_label_id' => [
                'nullable',
                'exists:record_labels,id',
            ],

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'status' => [
                'required',
                Rule::in(array_keys($this->statuses())),
            ],

            'published_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],

            'artist_ids' => ['nullable', 'array'],
            'artist_ids.*' => ['integer', 'distinct', 'exists:artists,id'],

            'genre_ids' => ['nullable', 'array'],
            'genre_ids.*' => ['integer', 'distinct', 'exists:genres,id'],
        ]);
    }

    /**
     * Synchronisation des artistes et des genres.
     */
    private function syncRelations(
        Album $album,
        array $artistIds,
        array $genreIds
    ): void {
        $artistData = [];

        foreach (array_values($artistIds) as $index => $artistId) {
            $artistData[$artistId] = [
                'role' => $index === 0 ? 'primary' : 'featured',
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ];
        }

        $album->artists()->sync($artistData);
        $album->genres()->sync($genreIds);
    }

    /**
     * Génération d'un slug unique.
     */
    private function generateSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'album';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Album::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
