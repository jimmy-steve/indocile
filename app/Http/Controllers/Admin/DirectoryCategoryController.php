<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DirectoryCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DirectoryCategoryController extends Controller
{
    /**
     * Affiche les catégories.
     */
    public function index(): View
    {
        $categories = DirectoryCategory::query()
            ->withCount('entries')
            ->ordered()
            ->paginate(20);

        return view('admin.directory-categories.index', compact('categories'));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        return view('admin.directory-categories.create');
    }

    /**
     * Enregistre une catégorie.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:directory_categories,slug'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?? $validated['name']
        );

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('directory/categories', 'public');
        }

        DirectoryCategory::create($validated);

        return redirect()
            ->route('admin.directory-categories.index')
            ->with('success', 'La catégorie a été créée.');
    }

    /**
     * Affiche une catégorie.
     */
    public function show(DirectoryCategory $directoryCategory): View
    {
        $directoryCategory->load('entries');

        return view('admin.directory-categories.show', compact('directoryCategory'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(DirectoryCategory $directoryCategory): View
    {
        return view('admin.directory-categories.edit', compact('directoryCategory'));
    }

    /**
     * Met à jour une catégorie.
     */
    public function update(
        Request $request,
        DirectoryCategory $directoryCategory
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('directory_categories', 'slug')
                    ->ignore($directoryCategory->id),
            ],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?? $validated['name'],
            $directoryCategory->id
        );

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($directoryCategory->image) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($directoryCategory->image);
            }

            $validated['image'] = $request->file('image')
                ->store('directory/categories', 'public');
        } else {
            unset($validated['image']);
        }

        $directoryCategory->update($validated);

        return redirect()
            ->route('admin.directory-categories.index')
            ->with('success', 'La catégorie a été mise à jour.');
    }

    /**
     * Supprime une catégorie.
     */
    public function destroy(
        DirectoryCategory $directoryCategory
    ): RedirectResponse {
        $directoryCategory->delete();

        return redirect()
            ->route('admin.directory-categories.index')
            ->with('success', 'La catégorie a été supprimée.');
    }

    /**
     * Génère un slug unique.
     */
    private function generateSlug(string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);
        $slug = $baseSlug;
        $counter = 1;

        while (
            DirectoryCategory::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
