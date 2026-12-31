<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArtistController extends Controller
{
    public function index(Request $request): View
    {
        $query = Artist::query()
            ->with('author')
            ->withCount('albums');

        // Recherche
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Filtre par type
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filtre par mise en vedette
        if ($request->filled('featured')) {
            $query->where(
                'is_featured',
                $request->input('featured') === 'yes'
            );
        }

        $artists = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalArtists = Artist::count();

        $publishedArtists = Artist::where('status', Artist::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->count();

        $draftArtists = Artist::where('status', Artist::STATUS_DRAFT)->count();

        $featuredArtists = Artist::where('is_featured', true)->count();

        return view('admin.artists.index', compact(
            'artists',
            'totalArtists',
            'publishedArtists',
            'draftArtists',
            'featuredArtists'
        ));
    }

    public function create(): View
    {
        return view('admin.artists.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:artists,slug'],
            'subtitle' => ['nullable', 'string', 'max:255'],

            'type' => [
                'required',
                Rule::in(array_keys(Artist::types())),
            ],

            'biography' => ['nullable', 'string'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['nullable', 'string', 'max:100'],

            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'profile_image_alt' => ['nullable', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'city' => ['nullable', 'string', 'max:150'],
            'region' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:150'],

            'website' => ['nullable', 'url', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url', 'max:255'],

            'status' => [
                'required',
                Rule::in(array_keys(Artist::statuses())),
            ],

            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['author_id'] = $request->user()->id;

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['name']
        );

        $validated['genres'] = $this->cleanArray($validated['genres'] ?? []);
        $validated['social_links'] = collect($request->input('social_links', []))
            ->filter(fn($url) => filled($url))
            ->values()
            ->all();

        $validated['is_featured'] = $request->boolean('is_featured');

        $validated['published_at'] = $validated['status'] === Artist::STATUS_PUBLISHED
            ? now()
            : null;

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')
                ->store('artists/profiles', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('artists/covers', 'public');
        }

        Artist::create($validated);

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'La fiche artiste a été créée avec succès.');
    }

    public function edit(Artist $artist): View
    {
        $artist->loadCount('albums');

        return view('admin.artists.edit', compact('artist'));
    }

    public function update(Request $request, Artist $artist): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('artists', 'slug')->ignore($artist->id),
            ],
            'subtitle' => ['nullable', 'string', 'max:255'],

            'type' => [
                'required',
                Rule::in(array_keys(Artist::types())),
            ],

            'biography' => ['nullable', 'string'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['nullable', 'string', 'max:100'],

            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'profile_image_alt' => ['nullable', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'city' => ['nullable', 'string', 'max:150'],
            'region' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:150'],

            'website' => ['nullable', 'url', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['nullable', 'url', 'max:255'],

            'status' => [
                'required',
                Rule::in(array_keys(Artist::statuses())),
            ],

            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $artist->slug,
            $artist->id
        );

        $validated['genres'] = $this->cleanArray($validated['genres'] ?? []);
        $validated['social_links'] = collect($request->input('social_links', []))
            ->filter(fn($url) => filled($url))
            ->values()
            ->all();

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['status'] === Artist::STATUS_PUBLISHED) {
            $validated['published_at'] = $artist->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        if ($request->hasFile('profile_image')) {
            if ($artist->profile_image) {
                Storage::disk('public')->delete($artist->profile_image);
            }

            $validated['profile_image'] = $request->file('profile_image')
                ->store('artists/profiles', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($artist->cover_image) {
                Storage::disk('public')->delete($artist->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('artists/covers', 'public');
        }

        $artist->update($validated);

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'La fiche artiste a été mise à jour.');
    }

    public function destroy(Artist $artist): RedirectResponse
    {
        $artist->delete();

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'La fiche artiste a été supprimée.');
    }

    /**
     * Génère un slug unique.
     */
    private function generateSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'artiste';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Artist::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Nettoie les tableaux reçus des formulaires.
     */
    private function cleanArray(array $values): array
    {
        return array_values(array_filter(
            $values,
            fn($value) => is_string($value) && trim($value) !== ''
        ));
    }
}
