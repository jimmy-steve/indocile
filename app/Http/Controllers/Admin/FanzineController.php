<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fanzine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

        return view('admin.fanzines.create', compact(
            'fanzine',
            'statuses'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:fanzines,slug'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'cover_image_alt' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Fanzine::statuses()))],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['author_id'] = auth()->id();
        $validated['slug'] = $this->uniqueSlug(
            $validated['slug'] ?: $validated['name']
        );

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')
                ->store('fanzines/covers', 'public');
        }

        if ($validated['is_featured']) {
            Fanzine::query()->update(['is_featured' => false]);
        }

        Fanzine::create($validated);

        return redirect()
            ->route('admin.fanzines.index')
            ->with('success', 'Le fanzine a été ajouté au répertoire.');
    }

    public function show(Fanzine $fanzine)
    {
        $fanzine->load([
            'author',
            'issues',
        ]);

        return view('admin.fanzines.show', compact('fanzine'));
    }

    public function edit(Fanzine $fanzine)
    {
        $statuses = Fanzine::statuses();

        return view('admin.fanzines.edit', compact(
            'fanzine',
            'statuses'
        ));
    }

    public function update(Request $request, Fanzine $fanzine)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('fanzines', 'slug')->ignore($fanzine->id),
            ],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'cover_image_alt' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(Fanzine::statuses()))],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $this->uniqueSlug(
            $validated['slug'] ?: $validated['name'],
            $fanzine->id
        );

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            if ($fanzine->cover_image) {
                Storage::disk('public')->delete($fanzine->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')
                ->store('fanzines/covers', 'public');
        }

        if ($validated['is_featured']) {
            Fanzine::where('id', '!=', $fanzine->id)
                ->update(['is_featured' => false]);
        }

        $fanzine->update($validated);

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

        if ($fanzine->cover_image) {
            Storage::disk('public')->delete($fanzine->cover_image);
        }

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
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
