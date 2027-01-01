<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DirectoryCategory;
use App\Models\DirectoryEntry;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DirectoryEntryController extends Controller
{
    /**
     * Affiche les fiches du répertoire.
     */
    public function index(Request $request): View
    {
        $entries = DirectoryEntry::query()
            ->with([
                'categories',
                'author',
                'media',
            ])
            ->withCount('categories')
            ->search($request->input('search'))
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('categories', function ($categoryQuery) use ($request) {
                    $categoryQuery->where(
                        'directory_categories.id',
                        $request->input('category')
                    );
                });
            })
            ->when($request->filled('featured'), function ($query) use ($request) {
                $query->where(
                    'is_featured',
                    $request->boolean('featured')
                );
            })
            ->when($request->filled('region'), function ($query) use ($request) {
                $query->where('region', $request->input('region'));
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $categories = DirectoryCategory::query()
            ->withCount('entries')
            ->ordered()
            ->get();

        return view('admin.directory-entries.index', compact(
            'entries',
            'categories'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $categories = DirectoryCategory::query()
            ->ordered()
            ->get();

        $mediaLibrary = Media::active()
            ->images()
            ->latest()
            ->get();

        return view('admin.directory-entries.create', compact(
            'categories',
            'mediaLibrary'
        ));
    }

    /**
     * Enregistre une nouvelle fiche.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEntry($request);

        $validated['author_id'] = auth()->id();

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?? $validated['name']
        );

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['status'] === DirectoryEntry::STATUS_PUBLISHED) {
            $validated['published_at'] = $validated['published_at'] ?? now();
        } else {
            $validated['published_at'] = null;
        }

        // Ancien système de téléversement conservé.
        $validated['logo'] = $request->file('logo')
            ?->store('directory/logos', 'public');

        $validated['cover_image'] = $request->file('cover_image')
            ?->store('directory/covers', 'public');

        $categoryIds = $validated['category_ids'] ?? [];

        $logoMediaId = $validated['selected_logo_media_id'] ?? null;
        $coverMediaId = $validated['selected_cover_media_id'] ?? null;

        unset(
            $validated['category_ids'],
            $validated['selected_logo_media_id'],
            $validated['selected_cover_media_id'],
            $validated['remove_logo_media'],
            $validated['remove_cover_media']
        );

        $entry = DirectoryEntry::create($validated);

        $entry->categories()->sync($categoryIds);

        // Associer le logo sélectionné dans la médiathèque.
        if ($logoMediaId) {
            $this->attachMedia($entry, 'logo', $logoMediaId);
        }

        // Associer la couverture sélectionnée dans la médiathèque.
        if ($coverMediaId) {
            $this->attachMedia($entry, 'cover', $coverMediaId);
        }

        return redirect()
            ->route('admin.directory-entries.index')
            ->with('success', 'La fiche a été créée avec succès.');
    }

    /**
     * Affiche une fiche.
     */
    public function show(DirectoryEntry $directoryEntry): View
    {
        $directoryEntry->load([
            'categories',
            'author',
            'media',
        ]);

        return view('admin.directory-entries.show', [
            'entry' => $directoryEntry,
        ]);
    }

    /**
     * Formulaire de modification.
     */
    public function edit(DirectoryEntry $directoryEntry): View
    {
        $directoryEntry->load([
            'categories',
            'media',
        ]);

        $categories = DirectoryCategory::query()
            ->ordered()
            ->get();

        $mediaLibrary = Media::active()
            ->images()
            ->latest()
            ->get();

        $selectedLogoMedia = $directoryEntry
            ->mediaCollection('logo')
            ->first();

        $selectedCoverMedia = $directoryEntry
            ->mediaCollection('cover')
            ->first();

        return view('admin.directory-entries.edit', [
            'entry' => $directoryEntry,
            'categories' => $categories,
            'mediaLibrary' => $mediaLibrary,
            'selectedLogoMedia' => $selectedLogoMedia,
            'selectedCoverMedia' => $selectedCoverMedia,
        ]);
    }

    /**
     * Met à jour une fiche.
     */
    public function update(
        Request $request,
        DirectoryEntry $directoryEntry
    ): RedirectResponse {
        $validated = $this->validateEntry($request, $directoryEntry);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?? $validated['name'],
            $directoryEntry->id
        );

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($validated['status'] === DirectoryEntry::STATUS_PUBLISHED) {
            $validated['published_at'] = $validated['published_at']
                ?? $directoryEntry->published_at
                ?? now();
        } elseif ($validated['status'] === DirectoryEntry::STATUS_DRAFT) {
            $validated['published_at'] = null;
        }

        // Logo : ancien téléversement direct.
        if ($request->hasFile('logo')) {
            if ($directoryEntry->logo) {
                Storage::disk('public')->delete($directoryEntry->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('directory/logos', 'public');
        } else {
            unset($validated['logo']);
        }

        // Couverture : ancien téléversement direct.
        if ($request->hasFile('cover_image')) {
            if ($directoryEntry->cover_image) {
                Storage::disk('public')->delete($directoryEntry->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('directory/covers', 'public');
        } else {
            unset($validated['cover_image']);
        }

        $categoryIds = $validated['category_ids'] ?? [];

        $logoMediaId = $validated['selected_logo_media_id'] ?? null;
        $coverMediaId = $validated['selected_cover_media_id'] ?? null;

        $removeLogoMedia = $request->boolean('remove_logo_media');
        $removeCoverMedia = $request->boolean('remove_cover_media');

        unset(
            $validated['category_ids'],
            $validated['selected_logo_media_id'],
            $validated['selected_cover_media_id'],
            $validated['remove_logo_media'],
            $validated['remove_cover_media']
        );

        $directoryEntry->update($validated);

        $directoryEntry->categories()->sync($categoryIds);

        // Logo : modifier, retirer ou conserver.
        if ($removeLogoMedia) {
            $this->detachMedia($directoryEntry, 'logo');
        } elseif ($logoMediaId) {
            $this->attachMedia($directoryEntry, 'logo', $logoMediaId);
        }

        // Couverture : modifier, retirer ou conserver.
        if ($removeCoverMedia) {
            $this->detachMedia($directoryEntry, 'cover');
        } elseif ($coverMediaId) {
            $this->attachMedia($directoryEntry, 'cover', $coverMediaId);
        }

        return redirect()
            ->route('admin.directory-entries.index')
            ->with('success', 'La fiche a été mise à jour.');
    }

    /**
     * Supprime une fiche (suppression logique).
     */
    public function destroy(DirectoryEntry $directoryEntry): RedirectResponse
    {
        $directoryEntry->delete();

        return redirect()
            ->route('admin.directory-entries.index')
            ->with('success', 'La fiche a été archivée dans la corbeille.');
    }

    /**
     * Associe un média à une collection.
     */
    private function attachMedia(
        DirectoryEntry $entry,
        string $collection,
        int $mediaId
    ): void {
        $this->detachMedia($entry, $collection);

        $entry->media()->attach($mediaId, [
            'collection_name' => $collection,
            'sort_order' => 0,
            'alt_text_override' => null,
            'is_featured' => $collection === 'cover',
        ]);
    }

    /**
     * Retire les médias d'une collection sans supprimer le fichier
     * de la médiathèque centrale.
     */
    private function detachMedia(
        DirectoryEntry $entry,
        string $collection
    ): void {
        $mediaIds = $entry->mediaCollection($collection)
            ->pluck('medias.id')
            ->all();

        if (!empty($mediaIds)) {
            $entry->media()->detach($mediaIds);
        }
    }

    /**
     * Règles de validation communes.
     */
    /**
     * Règles de validation communes.
     */
    private function validateEntry(
        Request $request,
        ?DirectoryEntry $entry = null
    ): array {
        return $request->validate([

            /*
        |--------------------------------------------------------------------------
        | Informations générales
        |--------------------------------------------------------------------------
        */

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('directory_entries', 'slug')
                    ->ignore($entry?->id),
            ],

            'subtitle' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            /*
        |--------------------------------------------------------------------------
        | Images téléversées directement
        |--------------------------------------------------------------------------
        */

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:5120',
            ],

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:8192',
            ],

            'cover_image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
        |--------------------------------------------------------------------------
        | Sélection dans la médiathèque
        |--------------------------------------------------------------------------
        */

            'selected_logo_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id'),
            ],

            'selected_cover_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id'),
            ],

            /*
        |--------------------------------------------------------------------------
        | Suppression des médias associés
        |--------------------------------------------------------------------------
        */

            'remove_logo_media' => [
                'nullable',
                'boolean',
            ],

            'remove_cover_media' => [
                'nullable',
                'boolean',
            ],

            /*
        |--------------------------------------------------------------------------
        | Coordonnées et contact
        |--------------------------------------------------------------------------
        */

            'website' => [
                'nullable',
                'url',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'region' => [
                'nullable',
                'string',
                'max:100',
            ],

            'country' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
        |--------------------------------------------------------------------------
        | Réseaux sociaux
        |--------------------------------------------------------------------------
        */

            'social_links' => [
                'nullable',
                'array',
            ],

            'social_links.*' => [
                'nullable',
                'url',
                'max:255',
            ],

            /*
        |--------------------------------------------------------------------------
        | Publication
        |--------------------------------------------------------------------------
        */

            'status' => [
                'required',
                Rule::in(array_keys(DirectoryEntry::statuses())),
            ],

            'is_featured' => [
                'nullable',
                'boolean',
            ],

            'published_at' => [
                'nullable',
                'date',
            ],

            /*
        |--------------------------------------------------------------------------
        | Catégories
        |--------------------------------------------------------------------------
        */

            'category_ids' => [
                'nullable',
                'array',
            ],

            'category_ids.*' => [
                'integer',
                'distinct',
                'exists:directory_categories,id',
            ],

        ]);
    }

    /**
     * Génère un slug unique.
     */
    private function generateSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($value);
        $slug = $baseSlug;
        $counter = 1;

        while (
            DirectoryEntry::withTrashed()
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
}
