<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\MediaCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class MediaController extends Controller
{
    /**
     * Afficher la médiathèque.
     */
    public function index(Request $request): View
    {
        $query = Media::with(['uploader', 'categories'])
            ->withCount([
                'articles',
                'artists',
                'albums',
                'events',
                'fanzines',
                'directoryEntries',
                'communityPosts',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('original_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            match ($request->type) {
                'image' => $query->where('mime_type', 'like', 'image/%'),
                'video' => $query->where('mime_type', 'like', 'video/%'),
                'audio' => $query->where('mime_type', 'like', 'audio/%'),
                'document' => $query->where(function ($q) {
                    $q->where('mime_type', 'like', 'application/%')
                        ->orWhere('mime_type', 'like', 'text/%');
                }),
                default => null,
            };
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('media_categories.id', $request->category);
            });
        }

        if ($request->boolean('archived')) {
            $query->where('is_archived', true);
        } else {
            $query->where('is_archived', false);
        }

        $medias = $query->latest()->paginate(24)->withQueryString();

        $categories = MediaCategory::active()->ordered()->get();

        $stats = [
            'total' => Media::count(),
            'images' => Media::images()->count(),
            'videos' => Media::videos()->count(),
            'audios' => Media::audios()->count(),
            'documents' => Media::documents()->count(),
            'archived' => Media::archived()->count(),
        ];

        return view('admin.media.index', compact(
            'medias',
            'categories',
            'stats'
        ));
    }

    /**
     * Formulaire de téléversement.
     */
    public function create(): View
    {
        $categories = MediaCategory::active()->ordered()->get();

        return view('admin.media.create', compact('categories'));
    }

    /**
     * Téléverser plusieurs fichiers.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:30'],
            'files.*' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,svg,pdf,doc,docx,txt,mp4,webm,mp3,wav,ogg',
                'max:51200',
            ],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => [
                'integer',
                'exists:media_categories,id',
            ],
        ]);

        $uploaded = 0;

        foreach ($request->file('files', []) as $file) {
            $path = $file->store('medias/' . now()->format('Y/m'), 'public');

            if (!$path) {
                continue;
            }

            $mimeType = $file->getMimeType();

            $width = null;
            $height = null;

            if (
                str_starts_with((string) $mimeType, 'image/')
                && $mimeType !== 'image/svg+xml'
            ) {
                $dimensions = @getimagesize($file->getRealPath());

                if ($dimensions) {
                    $width = $dimensions[0];
                    $height = $dimensions[1];
                }
            }

            try {
                DB::transaction(function () use (
                    $file,
                    $path,
                    $mimeType,
                    $width,
                    $height,
                    $validated,
                    &$uploaded
                ) {
                    $media = Media::create([
                        'title' => pathinfo(
                            $file->getClientOriginalName(),
                            PATHINFO_FILENAME
                        ),
                        'original_name' => $file->getClientOriginalName(),
                        'file_name' => basename($path),
                        'disk' => 'public',
                        'path' => $path,
                        'mime_type' => $mimeType,
                        'extension' => strtolower(
                            $file->getClientOriginalExtension()
                        ),
                        'size' => $file->getSize(),
                        'width' => $width,
                        'height' => $height,
                        'uploaded_by' => auth()->id(),
                        'is_archived' => false,
                    ]);

                    if (!empty($validated['category_ids'])) {
                        $media->categories()->sync(
                            $validated['category_ids']
                        );
                    }

                    $uploaded++;
                });
            } catch (Throwable $exception) {
                Storage::disk('public')->delete($path);

                throw $exception;
            }
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', "{$uploaded} fichier(s) téléversé(s) avec succès.");
    }

    /**
     * Voir les détails d'un média.
     */
    public function show(Media $media): View
    {
        $media->load([
            'uploader',
            'categories',
            'articles',
            'artists',
            'albums',
            'events',
            'fanzines',
            'directoryEntries',
            'communityPosts',
        ]);

        return view('admin.media.show', compact('media'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Media $media): View
    {
        $categories = MediaCategory::active()->ordered()->get();

        $media->load('categories');

        return view('admin.media.edit', compact(
            'media',
            'categories'
        ));
    }

    /**
     * Modifier les informations d'un média.
     */
    public function update(Request $request, Media $media): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => [
                'integer',
                'exists:media_categories,id',
            ],
        ]);

        $media->update([
            'title' => $validated['title'] ?? null,
            'alt_text' => $validated['alt_text'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        $media->categories()->sync(
            $validated['category_ids'] ?? []
        );

        return redirect()
            ->route('admin.media.show', $media)
            ->with('success', 'Média mis à jour.');
    }

    /**
     * Archiver ou restaurer un média.
     */
    public function toggleArchive(Media $media): RedirectResponse
    {
        $media->update([
            'is_archived' => !$media->is_archived,
        ]);

        $message = $media->is_archived
            ? 'Média archivé.'
            : 'Média restauré dans la médiathèque.';

        return back()->with('success', $message);
    }

    /**
     * Supprimer un média et son fichier.
     */
    public function destroy(Media $media): RedirectResponse
    {
        if (
            $media->articles()->exists()
            || $media->artists()->exists()
            || $media->albums()->exists()
            || $media->events()->exists()
            || $media->fanzines()->exists()
            || $media->directoryEntries()->exists()
            || $media->communityPosts()->exists()
        ) {
            return back()->with(
                'error',
                'Ce média est utilisé dans un contenu. Retire d’abord ses associations.'
            );
        }

        Storage::disk($media->disk)->delete($media->path);

        $media->categories()->detach();

        $media->delete();

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Média supprimé.');
    }
}
