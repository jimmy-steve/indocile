<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('articles')
            ->orderBy('name')
            ->paginate(30);

        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateTag($request);

        $validated['slug'] = $this->makeSlug(
            $validated['slug'] ?? $validated['name']
        );

        Tag::create($validated);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Étiquette créée.');
    }

    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $this->validateTag($request, $tag);

        $validated['slug'] = $this->makeSlug(
            $validated['slug'] ?? $validated['name'],
            $tag->id
        );

        $tag->update($validated);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Étiquette mise à jour.');
    }

    public function destroy(Tag $tag)
    {
        $tag->articles()->detach();
        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Étiquette supprimée.');
    }

    private function validateTag(Request $request, ?Tag $tag = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('tags', 'slug')->ignore($tag?->id),
            ],

            'description' => ['nullable', 'string'],
        ]);
    }

    private function makeSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 2;

        while (
            Tag::where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
