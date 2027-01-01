<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fanzine;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FanzineController extends Controller
{
    public function index(Request $request)
    {
        $query = Fanzine::query()
            ->with('author')
            ->withCount('issues');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('publisher', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filter === 'featured') {
            $query->where('is_featured', true);
        }

        $fanzines = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => Fanzine::count(),
            'published' => Fanzine::where('status', Fanzine::STATUS_PUBLISHED)->count(),
            'drafts' => Fanzine::where('status', Fanzine::STATUS_DRAFT)->count(),
            'featured' => Fanzine::where('is_featured', true)->count(),
        ];

        return view('admin.fanzines.index', compact(
            'fanzines',
            'statistics'
        ));
    }

    public function create()
    {
        $fanzine = new Fanzine();
        $statuses = Fanzine::statuses();

        $mediaLibrary = $this->availableImages();
        $selectedCoverMedia = null;

        return view('admin.fanzines.create', compact(
            'fanzine',
            'statuses',
            'mediaLibrary',
            'selectedCoverMedia'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());

        DB::transaction(function () use ($request, $validated) {
            $validated['author_id'] = auth()->id();

            $validated['slug'] = $this->uniqueSlug(
                $validated['slug'] ?? $validated['name']
            );

            $validated['is_featured'] = $request->boolean('is_featured');

            // La couverture est gérée par la médiathèque.
            unset($validated['selected_cover_media_id']);

            if ($validated['is_featured']) {
                Fanzine::query()->update(['is_featured' => false]);
            }

            $fanzine = Fanzine::create($validated);

            if ($request->filled('selected_cover_media_id')) {
                $media = Media::findOrFail(
                    $request->integer('selected_cover_media_id')
                );

                $this->attachCoverMedia($fanzine, $media);
            }
        });

        return redirect()
            ->route('admin.fanzines.index')
            ->with('success', 'Le fanzine a été ajouté au répertoire.');
    }

    public function show(Fanzine $fanzine)
    {
        $fanzine->load([
            'author',
            'issues',
            'media',
        ]);

        return view('admin.fanzines.show', compact('fanzine'));
    }

    public function edit(Fanzine $fanzine)
    {
        $statuses = Fanzine::statuses();

        $mediaLibrary = $this->availableImages();

        $selectedCoverMedia = $fanzine
            ->mediaCollection('cover')
            ->first();

        return view('admin.fanzines.edit', compact(
            'fanzine',
            'statuses',
            'mediaLibrary',
            'selectedCoverMedia'
        ));
    }

    public function update(Request $request, Fanzine $fanzine)
    {
        $validated = $request->validate(
            $this->validationRules($fanzine)
        );

        DB::transaction(function () use ($request, $validated, $fanzine) {
            $validated['slug'] = $this->uniqueSlug(
                $validated['slug'] ?? $validated['name'],
                $fanzine->id
            );

            $validated['is_featured'] = $request->boolean('is_featured');

            unset($validated['selected_cover_media_id']);

            if ($validated['is_featured']) {
                Fanzine::where('id', '!=', $fanzine->id)
                    ->update(['is_featured' => false]);
            }

            $fanzine->update($validated);

            if ($request->filled('selected_cover_media_id')) {
                $media = Media::findOrFail(
                    $request->integer('selected_cover_media_id')
                );

                $this->attachCoverMedia($fanzine, $media);
            } elseif ($request->boolean('remove_cover_media')) {
                $this->removeCoverMedia($fanzine);
            }
        });

        return redirect()
            ->route('admin.fanzines.index')
            ->with('success', 'Le fanzine a été mis à jour.');
    }

    public function destroy(Fanzine $fanzine)
    {
        if ($fanzine->issues()->exists()) {
            return back()->with(
                'error',
                'Ce fanzine possède des numéros. Supprime ou archive ses numéros avant de le retirer.'
            );
        }

        // On détache la relation, mais on ne supprime jamais
        // le fichier de la médiathèque.
        $this->removeCoverMedia($fanzine);

        $fanzine->delete();

        return redirect()
            ->route('admin.fanzines.index')
            ->with('success', 'Le fanzine a été retiré du répertoire.');
    }

    public function toggleFeatured(Fanzine $fanzine)
    {
        $makeFeatured = !$fanzine->is_featured;

        if ($makeFeatured) {
            Fanzine::where('id', '!=', $fanzine->id)
                ->update(['is_featured' => false]);
        }

        $fanzine->update([
            'is_featured' => $makeFeatured,
        ]);

        return back()->with(
            'success',
            $makeFeatured
                ? 'Ce fanzine est maintenant à la une.'
                : 'Ce fanzine n’est plus à la une.'
        );
    }

    /**
     * Règles de validation communes.
     */
    private function validationRules(?Fanzine $fanzine = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'slug' => ['nullable', 'string', 'max:255'],

            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],

            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'selected_cover_media_id' => [
                'nullable',
                'integer',
                'exists:medias,id',
            ],

            'remove_cover_media' => ['nullable', 'boolean'],

            'status' => [
                'required',
                Rule::in(array_keys(Fanzine::statuses())),
            ],

            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Images disponibles dans la médiathèque.
     */
    private function availableImages()
    {
        return Media::query()
            ->where('is_archived', false)
            ->where('mime_type', 'like', 'image/%')
            ->latest()
            ->get();
    }

    /**
     * Associe une image à la collection cover du fanzine.
     */
    private function attachCoverMedia(Fanzine $fanzine, Media $media): void
    {
        $fanzine->mediaCollection('cover')->sync([
            $media->id => [
                'alt_text_override' => $fanzine->cover_image_alt
                    ?: $media->alt_text
                    ?: $fanzine->name,
                'is_featured' => true,
                'sort_order' => 0,
            ],
        ]);

        // Conserve le chemin dans le champ historique pour
        // assurer la compatibilité avec les vues existantes.
        $fanzine->forceFill([
            'cover_image' => $media->path,
            'cover_image_alt' => $fanzine->cover_image_alt
                ?: $media->alt_text
                ?: $fanzine->name,
        ])->save();
    }

    /**
     * Retire la relation sans supprimer le média.
     */
    private function removeCoverMedia(Fanzine $fanzine): void
    {
        $fanzine->mediaCollection('cover')->detach();

        $fanzine->forceFill([
            'cover_image' => null,
            'cover_image_alt' => null,
        ])->save();
    }

    /**
     * Génère un slug unique, y compris parmi les éléments supprimés.
     */
    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'fanzine';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Fanzine::withTrashed()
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
