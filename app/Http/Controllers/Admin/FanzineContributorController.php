<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FanzineContributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FanzineContributorController extends Controller
{
    /**
     * Liste des collaborateurs.
     */
    public function index(Request $request): View
    {
        $query = FanzineContributor::query()
            ->withCount('issues');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('biography', 'like', "%{$search}%");
            });
        }

        // Filtre par type
        if ($request->filled('type')) {
            $query->where('contributor_type', $request->type);
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $contributors = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $statistics = [
            'total' => FanzineContributor::count(),
            'active' => FanzineContributor::where('is_active', true)->count(),
            'inactive' => FanzineContributor::where('is_active', false)->count(),
            'with_issues' => FanzineContributor::has('issues')->count(),
        ];

        $types = $this->contributorTypes();

        return view('admin.fanzine-contributors.index', compact(
            'contributors',
            'statistics',
            'types'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $contributor = new FanzineContributor();

        $types = $this->contributorTypes();

        return view('admin.fanzine-contributors.create', compact(
            'contributor',
            'types'
        ));
    }

    /**
     * Enregistrement d'un collaborateur.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:fanzine_contributors,slug',
            ],

            'email' => ['nullable', 'email', 'max:255'],

            'website' => ['nullable', 'url', 'max:255'],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'biography' => ['nullable', 'string'],

            'contributor_type' => [
                'required',
                'string',
                Rule::in(array_keys($this->contributorTypes())),
            ],

            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $this->generateUniqueSlug(
            $validated['slug'] ?: $validated['name']
        );

        $validated['is_active'] = $request->boolean('is_active');

        // Avatar
        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')
                ->store('fanzines/contributors', 'public');
        } else {
            unset($validated['avatar']);
        }

        $contributor = FanzineContributor::create($validated);

        return redirect()
            ->route('admin.fanzine-contributors.show', $contributor)
            ->with('success', 'Le collaborateur a été créé avec succès.');
    }

    /**
     * Consultation d'un collaborateur.
     */
    public function show(FanzineContributor $fanzine_contributor): View
    {
        $contributor = $fanzine_contributor->load([
            'issues.fanzine',
        ]);

        return view('admin.fanzine-contributors.show', compact(
            'contributor'
        ));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(FanzineContributor $fanzine_contributor): View
    {
        $contributor = $fanzine_contributor->load('issues.fanzine');

        $types = $this->contributorTypes();

        return view('admin.fanzine-contributors.edit', compact(
            'contributor',
            'types'
        ));
    }

    /**
     * Mise à jour d'un collaborateur.
     */
    public function update(
        Request $request,
        FanzineContributor $fanzine_contributor
    ): RedirectResponse {
        $contributor = $fanzine_contributor;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('fanzine_contributors', 'slug')
                    ->ignore($contributor->id),
            ],

            'email' => ['nullable', 'email', 'max:255'],

            'website' => ['nullable', 'url', 'max:255'],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'biography' => ['nullable', 'string'],

            'contributor_type' => [
                'required',
                'string',
                Rule::in(array_keys($this->contributorTypes())),
            ],

            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugSource = $validated['slug'] ?: $validated['name'];

        $validated['slug'] = $this->generateUniqueSlug(
            $slugSource,
            $contributor->id
        );

        $validated['is_active'] = $request->boolean('is_active');

        // Remplacement de l'avatar
        if ($request->hasFile('avatar')) {
            if ($contributor->avatar) {
                Storage::disk('public')->delete($contributor->avatar);
            }

            $validated['avatar'] = $request->file('avatar')
                ->store('fanzines/contributors', 'public');
        } elseif ($request->boolean('remove_avatar')) {
            if ($contributor->avatar) {
                Storage::disk('public')->delete($contributor->avatar);
            }

            $validated['avatar'] = null;
        } else {
            unset($validated['avatar']);
        }

        $contributor->update($validated);

        return redirect()
            ->route('admin.fanzine-contributors.edit', $contributor)
            ->with('success', 'Le collaborateur a été mis à jour.');
    }

    /**
     * Suppression d'un collaborateur.
     */
    public function destroy(
        FanzineContributor $fanzine_contributor
    ): RedirectResponse {
        // Soft delete : les associations et le fichier restent conservés.
        $fanzine_contributor->delete();

        return redirect()
            ->route('admin.fanzine-contributors.index')
            ->with('success', 'Le collaborateur a été supprimé.');
    }

    /**
     * Types de collaborateurs disponibles.
     */
    private function contributorTypes(): array
    {
        return [
            'author' => 'Auteur / Autrice',
            'illustrator' => 'Illustrateur / Illustratrice',
            'photographer' => 'Photographe',
            'editor' => 'Éditeur / Éditrice',
            'designer' => 'Graphiste / Designer',
            'printer' => 'Imprimeur / Imprimeuse',
            'translator' => 'Traducteur / Traductrice',
            'other' => 'Autre',
        ];
    }

    /**
     * Génère un slug unique, y compris parmi les éléments supprimés.
     */
    private function generateUniqueSlug(
        string $value,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'collaborateur';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            FanzineContributor::withTrashed()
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
