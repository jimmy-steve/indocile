<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RecordLabel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RecordLabelController extends Controller
{
    public function index(Request $request)
    {
        $labels = RecordLabel::query()
            ->with('author')
            ->withCount('albums')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('featured'), function ($query) use ($request) {
                $query->where('is_featured', $request->featured === 'yes');
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalLabels = RecordLabel::count();
        $publishedLabels = RecordLabel::where('status', 'published')->count();
        $draftLabels = RecordLabel::where('status', 'draft')->count();
        $featuredLabels = RecordLabel::where('is_featured', true)->count();

        return view('admin.record-labels.index', compact(
            'labels',
            'totalLabels',
            'publishedLabels',
            'draftLabels',
            'featuredLabels'
        ));
    }

    public function create()
    {
        $label = new RecordLabel();

        return view('admin.record-labels.create', compact('label'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:record_labels,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:record_labels,slug'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'website' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:150'],
            'region' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', Rule::in(array_keys(RecordLabel::statuses()))],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['author_id'] = $request->user()->id;
        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['name']
        );
        $validated['country'] = $validated['country'] ?: 'Canada';
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('record-labels', 'public');
        }

        RecordLabel::create($validated);

        return redirect()
            ->route('admin.record-labels.index')
            ->with('success', 'Maison de disques créée avec succès.');
    }

    public function edit(RecordLabel $record_label)
    {
        return view('admin.record-labels.edit', [
            'label' => $record_label,
        ]);
    }

    public function update(Request $request, RecordLabel $record_label)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('record_labels', 'name')->ignore($record_label->id),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('record_labels', 'slug')->ignore($record_label->id),
            ],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'website' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:150'],
            'region' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', Rule::in(array_keys(RecordLabel::statuses()))],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['slug'] ?: $validated['name'],
            $record_label->id
        );
        $validated['country'] = $validated['country'] ?: 'Canada';
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('logo')) {
            if ($record_label->logo) {
                Storage::disk('public')->delete($record_label->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('record-labels', 'public');
        }

        $record_label->update($validated);

        return redirect()
            ->route('admin.record-labels.index')
            ->with('success', 'Maison de disques modifiée avec succès.');
    }

    public function destroy(RecordLabel $record_label)
    {
        if ($record_label->albums()->exists()) {
            return back()->with(
                'error',
                'Cette maison de disques est associée à des albums. Retirez ces associations avant de la supprimer.'
            );
        }

        if ($record_label->logo) {
            Storage::disk('public')->delete($record_label->logo);
        }

        $record_label->delete();

        return redirect()
            ->route('admin.record-labels.index')
            ->with('success', 'Maison de disques supprimée.');
    }

    private function generateSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $counter = 1;

        while (
            RecordLabel::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
