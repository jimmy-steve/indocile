<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function index(Request $request)
    {
        $genres = Genre::query()
            ->with('parent')
            ->withCount(['artists', 'albums'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->status === 'active');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalGenres = Genre::count();
        $activeGenres = Genre::where('is_active', true)->count();
        $inactiveGenres = Genre::where('is_active', false)->count();
        $parentGenres = Genre::whereNull('parent_id')->count();

        return view('admin.genres.index', compact(
            'genres',
            'totalGenres',
            'activeGenres',
            'inactiveGenres',
            'parentGenres'
        ));
    }

    public function create()
    {
        $genre = new Genre();

        $parents = Genre::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('admin.genres.create', compact('genre', 'parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:genres,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:genres,slug'],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'exists:genres,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['name']
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('genres', 'public');
        }

        Genre::create($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Genre musical créé avec succès.');
    }

    public function edit(Genre $genre)
    {
        $parents = Genre::whereNull('parent_id')
            ->where('id', '!=', $genre->id)
            ->orderBy('name')
            ->get();

        return view('admin.genres.edit', compact('genre', 'parents'));
    }

    public function update(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('genres', 'name')->ignore($genre->id)],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('genres', 'slug')->ignore($genre->id)],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'exists:genres,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if (($validated['parent_id'] ?? null) == $genre->id) {
            return back()
                ->withErrors(['parent_id' => 'Un genre ne peut pas être son propre parent.'])
                ->withInput();
        }

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['name'],
            $genre->id
        );

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($genre->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($genre->image);
            }

            $validated['image'] = $request->file('image')
                ->store('genres', 'public');
        }

        $genre->update($validated);

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Genre musical modifié avec succès.');
    }

    public function destroy(Genre $genre)
    {
        if ($genre->children()->exists()) {
            return back()->with('error', 'Ce genre possède des sous-genres. Déplacez-les avant de le supprimer.');
        }

        if ($genre->artists()->exists() || $genre->albums()->exists()) {
            return back()->with('error', 'Ce genre est associé à des artistes ou des albums. Retirez ces associations avant de le supprimer.');
        }

        if ($genre->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($genre->image);
        }

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with('success', 'Genre musical supprimé.');
    }

    private function generateSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 1;

        while (
            Genre::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
