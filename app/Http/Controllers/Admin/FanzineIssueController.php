<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fanzine;
use App\Models\FanzineContributor;
use App\Models\FanzineIssue;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FanzineIssueController extends Controller
{
    /**
     * Liste des numéros.
     */
    public function index(Request $request)
    {
        $query = FanzineIssue::query()
            ->with(['fanzine'])
            ->withCount('contributors');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('fanzine', function ($fanzineQuery) use ($search) {
                        $fanzineQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('fanzine_id')) {
            $query->where('fanzine_id', $request->fanzine_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $issues = $query
            ->orderByDesc('published_at')
            ->orderByDesc('volume_number')
            ->orderByDesc('issue_number')
            ->paginate(15)
            ->withQueryString();

        $fanzines = Fanzine::orderBy('name')->get();

        $statistics = [
            'total' => FanzineIssue::count(),
            'published' => FanzineIssue::where(
                'status',
                FanzineIssue::STATUS_PUBLISHED
            )->count(),
            'drafts' => FanzineIssue::where(
                'status',
                FanzineIssue::STATUS_DRAFT
            )->count(),
            'free' => FanzineIssue::where('is_free', true)->count(),
        ];

        return view('admin.fanzine-issues.index', compact(
            'issues',
            'fanzines',
            'statistics'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $issue = new FanzineIssue();

        $fanzines = Fanzine::orderBy('name')->get();

        $contributors = FanzineContributor::orderBy('name')->get();

        $statuses = FanzineIssue::statuses();

        $mediaLibrary = $this->availableImages();

        $selectedCoverMedia = null;

        return view('admin.fanzine-issues.create', compact(
            'issue',
            'fanzines',
            'contributors',
            'statuses',
            'mediaLibrary',
            'selectedCoverMedia'
        ));
    }

    /**
     * Enregistrement d'un numéro.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules()
        );

        $this->validateSelectedMedia($validated['selected_cover_media_id'] ?? null);

        $uploadedPdf = null;

        if ($request->hasFile('pdf_file')) {
            $uploadedPdf = $request->file('pdf_file')
                ->store('fanzines/issues', 'public');
        }

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $uploadedPdf
            ) {
                $validated['slug'] = $this->uniqueSlug(
                    $validated['slug'] ?? $this->defaultTitle($validated),
                    $validated['fanzine_id']
                );

                $validated['pdf_file'] = $uploadedPdf;

                $validated['is_free'] = $request->boolean('is_free');

                unset(
                    $validated['selected_cover_media_id'],
                    $validated['remove_cover_media'],
                    $validated['remove_pdf_file'],
                    $validated['contributors']
                );

                $issue = FanzineIssue::create($validated);

                if ($request->filled('contributors')) {
                    $issue->contributors()->sync(
                        $request->input('contributors', [])
                    );
                }

                if ($request->filled('selected_cover_media_id')) {
                    $media = Media::findOrFail(
                        $request->integer('selected_cover_media_id')
                    );

                    $this->attachCoverMedia($issue, $media);
                }
            });
        } catch (\Throwable $exception) {
            if ($uploadedPdf) {
                Storage::disk('public')->delete($uploadedPdf);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.fanzine-issues.index')
            ->with('success', 'Le numéro de fanzine a été créé.');
    }

    /**
     * Afficher un numéro.
     */
    public function show(FanzineIssue $fanzineIssue)
    {
        $fanzineIssue->load([
            'fanzine',
            'contributors',
            'media',
        ]);

        return view('admin.fanzine-issues.show', [
            'issue' => $fanzineIssue,
        ]);
    }

    /**
     * Formulaire de modification.
     */
    public function edit(int $issue): View
    {
        $issue = FanzineIssue::with(['fanzine', 'contributors'])
            ->findOrFail($issue);

        $fanzines = Fanzine::orderBy('name')->get();

        $contributors = FanzineContributor::where('is_active', true)
            ->orderBy('name')
            ->get();

        $statuses = FanzineIssue::statuses();

        $mediaLibrary = Media::images()
            ->latest()
            ->get();

        $selectedCoverMedia = $issue->mediaCollection('cover')
            ->first();

        return view('admin.fanzine-issues.edit', compact(
            'issue',
            'fanzines',
            'contributors',
            'statuses',
            'mediaLibrary',
            'selectedCoverMedia'
        ));
    }

    /**
     * Mise à jour d'un numéro.
     */
    public function update(Request $request, FanzineIssue $issue): RedirectResponse
    {
        $validated = $request->validate(
            $this->validationRules($issue)
        );

        $this->validateSelectedMedia($validated['selected_cover_media_id'] ?? null);

        $oldPdf = $issue->pdf_file;
        $uploadedPdf = null;

        if ($request->hasFile('pdf_file')) {
            $uploadedPdf = $request->file('pdf_file')
                ->store('fanzines/issues', 'public');
        }

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $issue,
                $uploadedPdf
            ) {
                $validated['slug'] = $this->uniqueSlug(
                    $validated['slug'] ?? $this->defaultTitle($validated),
                    $validated['fanzine_id'],
                    $issue->id
                );

                $validated['is_free'] = $request->boolean('is_free');

                if ($uploadedPdf) {
                    $validated['pdf_file'] = $uploadedPdf;
                } elseif ($request->boolean('remove_pdf_file')) {
                    $validated['pdf_file'] = null;
                } else {
                    unset($validated['pdf_file']);
                }

                unset(
                    $validated['selected_cover_media_id'],
                    $validated['remove_cover_media'],
                    $validated['remove_pdf_file'],
                    $validated['contributors']
                );

                $issue->update($validated);

                $issue->contributors()->sync(
                    $request->input('contributors', [])
                );

                if ($request->filled('selected_cover_media_id')) {
                    $media = Media::findOrFail(
                        $request->integer('selected_cover_media_id')
                    );

                    $this->attachCoverMedia($issue, $media);
                } elseif ($request->boolean('remove_cover_media')) {
                    $this->removeCoverMedia($issue);
                }
            });
        } catch (\Throwable $exception) {
            if ($uploadedPdf) {
                Storage::disk('public')->delete($uploadedPdf);
            }

            throw $exception;
        }

        // On supprime l'ancien PDF seulement après la mise à jour réussie.
        if (
            ($uploadedPdf || $request->boolean('remove_pdf_file'))
            && $oldPdf
            && $oldPdf !== $uploadedPdf
        ) {
            Storage::disk('public')->delete($oldPdf);
        }

        return redirect()
            ->route('admin.fanzine-issues.index')
            ->with('success', 'Le numéro de fanzine a été mis à jour.');
    }

    /**
     * Suppression logique.
     */
    public function destroy(FanzineIssue $fanzineIssue)
    {
        $this->removeCoverMedia($fanzineIssue);

        // Le PDF est conservé sur le disque lors de la suppression logique.
        $fanzineIssue->delete();

        return redirect()
            ->route('admin.fanzine-issues.index')
            ->with('success', 'Le numéro a été retiré du répertoire.');
    }

    /**
     * Règles de validation.
     */
    private function validationRules(?FanzineIssue $issue = null): array
    {
        return [
            'fanzine_id' => [
                'required',
                'integer',
                'exists:fanzines,id',
            ],

            'title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'issue_number' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'volume_number' => [
                'required',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'published_at' => [
                'nullable',
                'date',
            ],

            'cover_image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],

            'pdf_file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:51200',
            ],

            'page_count' => [
                'nullable',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'status' => [
                'required',
                Rule::in(array_keys(FanzineIssue::statuses())),
            ],

            'is_free' => [
                'nullable',
                'boolean',
            ],

            'selected_cover_media_id' => [
                'nullable',
                'integer',
                'exists:medias,id',
            ],

            'remove_cover_media' => [
                'nullable',
                'boolean',
            ],

            'remove_pdf_file' => [
                'nullable',
                'boolean',
            ],

            'contributors' => [
                'nullable',
                'array',
            ],

            'contributors.*' => [
                'integer',
                'exists:fanzine_contributors,id',
            ],
        ];
    }

    /**
     * Vérifie que le média sélectionné est bien une image.
     */
    private function validateSelectedMedia(?int $mediaId): void
    {
        if (!$mediaId) {
            return;
        }

        $media = Media::query()
            ->whereKey($mediaId)
            ->where('is_archived', false)
            ->where('mime_type', 'like', 'image/%')
            ->first();

        if (!$media) {
            abort(422, 'Le média sélectionné est indisponible ou n’est pas une image.');
        }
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
     * Associe la couverture à la collection cover.
     */
    private function attachCoverMedia(
        FanzineIssue $issue,
        Media $media
    ): void {
        $alt = $issue->cover_image_alt
            ?: $media->alt_text
            ?: $issue->title
            ?: 'Couverture du numéro';

        $issue->mediaCollection('cover')->sync([
            $media->id => [
                'alt_text_override' => $alt,
                'is_featured' => true,
                'sort_order' => 0,
            ],
        ]);

        $issue->forceFill([
            'cover_image' => $media->path,
            'cover_image_alt' => $alt,
        ])->save();
    }

    /**
     * Retire la couverture sans supprimer le média.
     */
    private function removeCoverMedia(FanzineIssue $issue): void
    {
        $issue->mediaCollection('cover')->detach();

        $issue->forceFill([
            'cover_image' => null,
            'cover_image_alt' => null,
        ])->save();
    }

    /**
     * Génère un titre de remplacement pour le slug.
     */
    private function defaultTitle(array $validated): string
    {
        return 'volume-' . $validated['volume_number']
            . '-numero-' . $validated['issue_number'];
    }

    /**
     * Génère un slug unique à l'intérieur d'un fanzine.
     */
    private function uniqueSlug(
        string $value,
        int $fanzineId,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'numero';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            FanzineIssue::withTrashed()
            ->where('fanzine_id', $fanzineId)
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
