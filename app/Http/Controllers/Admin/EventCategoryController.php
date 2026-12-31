<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventCategoryController extends Controller
{
    /**
     * Liste des catégories.
     */
    public function index(): View
    {
        $categories = EventCategory::query()
            ->withCount('events')
            ->ordered()
            ->paginate(15);

        return view('admin.event-categories.index', compact('categories'));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        return view('admin.event-categories.create');
    }

    /**
     * Enregistrement d'une catégorie.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['slug'] ?? $validated['name']
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('events/categories', 'public');
        }

        EventCategory::create($validated);

        return redirect()
            ->route('admin.event-categories.index')
            ->with('success', 'La catégorie a été créée avec succès.');
    }

    /**
     * Affichage d'une catégorie.
     */
    public function show(EventCategory $eventCategory): View
    {
        $eventCategory->load([
            'events' => function ($query) {
                $query->with('artists')->orderBy('starts_at');
            },
        ]);

        return view('admin.event-categories.show', compact('eventCategory'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(EventCategory $eventCategory): View
    {
        return view('admin.event-categories.edit', compact('eventCategory'));
    }

    /**
     * Mise à jour d'une catégorie.
     */
    public function update(
        Request $request,
        EventCategory $eventCategory
    ): RedirectResponse {
        $validated = $this->validateCategory($request, $eventCategory);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['slug'] ?? $validated['name'],
            $eventCategory
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($eventCategory->image) {
                Storage::disk('public')->delete($eventCategory->image);
            }

            $validated['image'] = $request->file('image')
                ->store('events/categories', 'public');
        }

        $eventCategory->update($validated);

        return redirect()
            ->route('admin.event-categories.edit', $eventCategory)
            ->with('success', 'La catégorie a été modifiée avec succès.');
    }

    /**
     * Suppression d'une catégorie.
     */
    public function destroy(EventCategory $eventCategory): RedirectResponse
    {
        if ($eventCategory->events()->exists()) {
            return redirect()
                ->route('admin.event-categories.index')
                ->with(
                    'error',
                    'Cette catégorie est associée à des événements. Retire-la de ces événements avant de la supprimer.'
                );
        }

        if ($eventCategory->image) {
            Storage::disk('public')->delete($eventCategory->image);
        }

        $eventCategory->delete();

        return redirect()
            ->route('admin.event-categories.index')
            ->with('success', 'La catégorie a été supprimée.');
    }

    /**
     * Validation des données.
     */
    private function validateCategory(
        Request $request,
        ?EventCategory $eventCategory = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('event_categories', 'slug')
                    ->ignore($eventCategory?->id),
            ],

            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /**
     * Génération d'un slug unique.
     */
    private function makeUniqueSlug(
        string $value,
        ?EventCategory $eventCategory = null
    ): string {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $counter = 2;

        while (
            EventCategory::query()
            ->where('slug', $slug)
            ->when(
                $eventCategory,
                fn($query) => $query->where('id', '!=', $eventCategory->id)
            )
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
