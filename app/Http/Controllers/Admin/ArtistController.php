<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArtistController extends Controller
{
    /**
     * Liste des artistes.
     */
    public function index(Request $request): View
    {
        $query = Artist::query()
            ->with('author')
            ->withCount('albums');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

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

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $mediaLibrary = $this->availableImages();

        $selectedProfileMedia = null;
        $selectedCoverMedia = null;

        return view('admin.artists.create', compact(
            'mediaLibrary',
            'selectedProfileMedia',
            'selectedCoverMedia'
        ));
    }

    /**
     * Enregistrement d'un artiste.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArtist($request);

        $validated['author_id'] = $request->user()->id;

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['name']
        );

        $validated['genres'] = $this->cleanArray(
            $validated['genres'] ?? []
        );

        $validated['social_links'] = collect(
            $request->input('social_links', [])
        )
            ->filter(fn($url) => filled($url))
            ->values()
            ->all();

        $validated['is_featured'] = $request->boolean('is_featured');

        $validated['published_at'] =
            $validated['status'] === Artist::STATUS_PUBLISHED
            ? now()
            : null;

        $profileMediaId = $validated['selected_profile_media_id'] ?? null;
        $coverMediaId = $validated['selected_cover_media_id'] ?? null;

        unset(
            $validated['selected_profile_media_id'],
            $validated['selected_cover_media_id'],
            $validated['remove_profile_media'],
            $validated['remove_cover_media']
        );

        $artist = DB::transaction(function () use (
            $validated,
            $profileMediaId,
            $coverMediaId
        ) {
            $artist = Artist::create($validated);

            if ($profileMediaId) {
                $this->attachMediaToCollection(
                    $artist,
                    (int) $profileMediaId,
                    'profile',
                    'profile_image',
                    'profile_image_alt'
                );
            }

            if ($coverMediaId) {
                $this->attachMediaToCollection(
                    $artist,
                    (int) $coverMediaId,
                    'cover',
                    'cover_image',
                    'cover_image_alt'
                );
            }

            return $artist;
        });

        return redirect()
            ->route('admin.artists.edit', $artist)
            ->with('success', 'La fiche artiste a été créée avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Artist $artist): View
    {
        $artist->loadCount('albums');

        $artist->load('media');

        $mediaLibrary = $this->availableImages();

        $selectedProfileMedia = $artist
            ->mediaCollection('profile')
            ->first();

        $selectedCoverMedia = $artist
            ->mediaCollection('cover')
            ->first();

        return view('admin.artists.edit', compact(
            'artist',
            'mediaLibrary',
            'selectedProfileMedia',
            'selectedCoverMedia'
        ));
    }

    /**
     * Mise à jour d'un artiste.
     */
    public function update(Request $request, Artist $artist): RedirectResponse
    {

        $validated = $this->validateArtist($request, $artist);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $artist->slug,
            $artist->id
        );

        $validated['genres'] = $this->cleanArray(
            $validated['genres'] ?? []
        );

        $validated['social_links'] = collect(
            $request->input('social_links', [])
        )
            ->filter(fn($url) => filled($url))
            ->values()
            ->all();

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['status'] === Artist::STATUS_PUBLISHED) {
            $validated['published_at'] = $artist->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        $profileMediaId = $validated['selected_profile_media_id'] ?? null;
        $coverMediaId = $validated['selected_cover_media_id'] ?? null;

        $removeProfileMedia = $request->boolean('remove_profile_media');
        $removeCoverMedia = $request->boolean('remove_cover_media');


        unset(
            $validated['selected_profile_media_id'],
            $validated['selected_cover_media_id'],
            $validated['remove_profile_media'],
            $validated['remove_cover_media']
        );

        DB::transaction(function () use (
            $artist,
            $validated,
            $profileMediaId,
            $coverMediaId,
            $removeProfileMedia,
            $removeCoverMedia
        ) {
            $artist->update($validated);

            // Photo de profil : remplacement ou retrait.
            if ($profileMediaId) {
                $this->attachMediaToCollection(
                    $artist,
                    (int) $profileMediaId,
                    'profile',
                    'profile_image',
                    'profile_image_alt'
                );
            } elseif ($removeProfileMedia) {
                $this->detachMediaFromCollection(
                    $artist,
                    'profile',
                    'profile_image',
                    'profile_image_alt'
                );
            }

            // Image de couverture : remplacement ou retrait.
            if ($coverMediaId) {
                $this->attachMediaToCollection(
                    $artist,
                    (int) $coverMediaId,
                    'cover',
                    'cover_image',
                    'cover_image_alt'
                );
            } elseif ($removeCoverMedia) {
                $this->detachMediaFromCollection(
                    $artist,
                    'cover',
                    'cover_image',
                    'cover_image_alt'
                );
            }
        });

        return redirect()
            ->route('admin.artists.edit', $artist)
            ->with('success', 'La fiche artiste a été mise à jour.');
    }

    /**
     * Suppression d'un artiste.
     */
    public function destroy(Artist $artist): RedirectResponse
    {
        $artist->delete();

        return redirect()
            ->route('admin.artists.index')
            ->with('success', 'La fiche artiste a été supprimée.');
    }

    /*
    |--------------------------------------------------------------------------
    | MÉDIATHÈQUE
    |--------------------------------------------------------------------------
    */

    /**
     * Images disponibles dans la médiathèque.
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
     * Associe une image à une collection de l'artiste.
     */
    private function attachMediaToCollection(
        Artist $artist,
        int $mediaId,
        string $collection,
        string $imageField,
        string $altField
    ): void {
        $media = Media::query()
            ->where('is_archived', false)
            ->where('mime_type', 'like', 'image/%')
            ->findOrFail($mediaId);

        $altText = request()->input($altField)
            ?: $media->alt_text
            ?: $artist->name;

        // Retire uniquement l'ancienne association.
        $this->deleteCollectionPivot($artist, $collection);

        // Met à jour le chemin historique utilisé par le site.
        $artist->forceFill([
            $imageField => $media->path,
            $altField => $altText,
        ])->save();

        // Crée la nouvelle association avec la médiathèque.
        $artist->media()->attach($media->id, [
            'collection_name' => $collection,
            'sort_order' => 0,
            'alt_text_override' => $altText,
            'is_featured' => true,
        ]);
    }

    /**
     * Retire une image d'une collection sans supprimer le fichier.
     */
    private function detachMediaFromCollection(
        Artist $artist,
        string $collection,
        string $imageField,
        string $altField
    ): void {
        $this->deleteCollectionPivot($artist, $collection);

        $artist->forceFill([
            $imageField => null,
            $altField => null,
        ])->save();
    }

    /**
     * Supprime uniquement l'association polymorphique ciblée.
     */
    private function deleteCollectionPivot(
        Artist $artist,
        string $collection
    ): void {
        DB::table('mediables')
            ->where('mediable_type', $artist->getMorphClass())
            ->where('mediable_id', $artist->id)
            ->where('collection_name', $collection)
            ->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    private function validateArtist(
        Request $request,
        ?Artist $artist = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('artists', 'slug')->ignore($artist?->id),
            ],

            'subtitle' => ['nullable', 'string', 'max:255'],

            'type' => [
                'required',
                Rule::in(array_keys(Artist::types())),
            ],

            'biography' => ['nullable', 'string'],

            'genres' => ['nullable', 'array'],
            'genres.*' => ['nullable', 'string', 'max:100'],

            'profile_image_alt' => ['nullable', 'string', 'max:255'],
            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'selected_profile_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id')->where(function ($query) {
                    $query->where('is_archived', false)
                        ->where('mime_type', 'like', 'image/%');
                }),
            ],

            'selected_cover_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id')->where(function ($query) {
                    $query->where('is_archived', false)
                        ->where('mime_type', 'like', 'image/%');
                }),
            ],

            'remove_profile_media' => ['nullable', 'boolean'],
            'remove_cover_media' => ['nullable', 'boolean'],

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
    }

    /*
    |--------------------------------------------------------------------------
    | UTILITAIRES
    |--------------------------------------------------------------------------
    */

    /**
     * Génère un slug unique.
     */
    private function generateSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'artiste';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Artist::withTrashed()
            ->where('slug', $slug)
            ->when(
                $ignoreId,
                fn($query) => $query->where('id', '!=', $ignoreId)
            )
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
