<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\DirectoryEntry;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Liste des événements.
     */
    public function index(Request $request): View
    {
        $query = Event::query()
            ->with(['categories', 'artists', 'venue', 'author']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('venue_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('event_categories.id', $request->category);
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('starts_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('starts_at', '<=', $request->date_to);
        }

        $events = $query
            ->orderByDesc('is_featured')
            ->orderBy('starts_at')
            ->paginate(15)
            ->withQueryString();

        $categories = EventCategory::query()
            ->ordered()
            ->get();

        $cities = Event::query()
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $stats = [
            'total' => Event::count(),
            'published' => Event::where('status', Event::STATUS_PUBLISHED)->count(),
            'drafts' => Event::where('status', Event::STATUS_DRAFT)->count(),
            'upcoming' => Event::published()->where('starts_at', '>=', now())->count(),
        ];

        return view('admin.events.index', compact(
            'events',
            'categories',
            'cities',
            'stats'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $categories = EventCategory::active()->ordered()->get();

        $artists = Artist::query()
            ->orderBy('name')
            ->get();

        $venues = DirectoryEntry::query()
            ->orderBy('name')
            ->get();

        return view('admin.events.create', compact(
            'categories',
            'artists',
            'venues'
        ));
    }

    /**
     * Enregistrement d'un événement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);

        $data = Arr::except($validated, [
            'category_ids',
            'artist_ids',
        ]);

        $data['author_id'] = auth()->id();
        $data['slug'] = $this->makeUniqueSlug($validated['slug'] ?? $validated['name']);

        $timezone = $validated['timezone'] ?? 'America/Toronto';

        $data['starts_at'] = Carbon::parse(
            $validated['starts_at'],
            $timezone
        )->utc();

        $data['ends_at'] = !empty($validated['ends_at'])
            ? Carbon::parse($validated['ends_at'], $timezone)->utc()
            : null;

        $data = $this->handleVenue($data);
        $data = $this->handleImages($request, $data);

        if ($data['status'] === Event::STATUS_PUBLISHED) {
            $data['published_at'] = now();
        } else {
            $data['published_at'] = null;
        }

        $event = Event::create($data);

        $event->categories()->sync($validated['category_ids'] ?? []);
        $event->artists()->sync($validated['artist_ids'] ?? []);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('success', 'L’événement a été créé avec succès.');
    }

    /**
     * Affichage d'un événement dans l'administration.
     */
    public function show(Event $event): View
    {
        $event->load([
            'categories',
            'artists',
            'venue',
            'author',
        ]);

        return view('admin.events.show', compact('event'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Event $event): View
    {
        $categories = EventCategory::ordered()->get();

        $artists = Artist::query()
            ->orderBy('name')
            ->get();

        $venues = DirectoryEntry::query()
            ->orderBy('name')
            ->get();

        $event->load(['categories', 'artists', 'venue']);

        return view('admin.events.edit', compact(
            'event',
            'categories',
            'artists',
            'venues'
        ));
    }

    /**
     * Mise à jour d'un événement.
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $this->validateEvent($request, $event);

        $data = Arr::except($validated, [
            'category_ids',
            'artist_ids',
        ]);

        $data['slug'] = $this->makeUniqueSlug(
            $validated['slug'] ?? $validated['name'],
            $event
        );

        $timezone = $validated['timezone'] ?? 'America/Toronto';

        $data['starts_at'] = Carbon::parse(
            $validated['starts_at'],
            $timezone
        )->utc();

        $data['ends_at'] = !empty($validated['ends_at'])
            ? Carbon::parse($validated['ends_at'], $timezone)->utc()
            : null;

        $data = $this->handleVenue($data);
        $data = $this->handleImages($request, $data);

        if ($data['status'] === Event::STATUS_PUBLISHED) {
            $data['published_at'] = $event->published_at ?? now();
        } else {
            $data['published_at'] = null;
        }

        $event->update($data);

        $event->categories()->sync($validated['category_ids'] ?? []);
        $event->artists()->sync($validated['artist_ids'] ?? []);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('success', 'L’événement a été modifié avec succès.');
    }

    /**
     * Suppression logique d'un événement.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'L’événement a été supprimé.');
    }

    /**
     * Validation des données.
     */
    private function validateEvent(Request $request, ?Event $event = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('events', 'slug')->ignore($event?->id),
            ],

            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'timezone' => ['required', 'timezone'],

            'is_all_day' => ['nullable', 'boolean'],

            'directory_entry_id' => [
                'nullable',
                'exists:directory_entries,id',
            ],

            'venue_name' => ['nullable', 'string', 'max:255'],
            'venue_address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],

            'admission_type' => [
                'required',
                Rule::in([
                    Event::ADMISSION_FREE,
                    Event::ADMISSION_PAID,
                    Event::ADMISSION_DONATION,
                ]),
            ],

            'price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'ticket_url' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],

            'status' => [
                'required',
                Rule::in([
                    Event::STATUS_DRAFT,
                    Event::STATUS_PUBLISHED,
                    Event::STATUS_CANCELLED,
                    Event::STATUS_ARCHIVED,
                ]),
            ],

            'is_featured' => ['nullable', 'boolean'],

            'poster' => ['nullable', 'image', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:event_categories,id'],

            'artist_ids' => ['nullable', 'array'],
            'artist_ids.*' => ['integer', 'exists:artists,id'],
        ]);
    }

    /**
     * Génération d'un slug unique.
     */
    private function makeUniqueSlug(string $value, ?Event $event = null): string
    {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $counter = 2;

        while (
            Event::withTrashed()
            ->where('slug', $slug)
            ->when($event, fn($query) => $query->where('id', '!=', $event->id))
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Copie les coordonnées du lieu dans l'événement.
     */
    private function handleVenue(array $data): array
    {
        if (empty($data['directory_entry_id'])) {
            return $data;
        }

        $venue = DirectoryEntry::find($data['directory_entry_id']);

        if (!$venue) {
            return $data;
        }

        $data['venue_name'] = $venue->name;
        $data['venue_address'] = $venue->address;
        $data['city'] = $venue->city;
        $data['region'] = $venue->region;
        $data['country'] = $venue->country ?? 'Canada';

        return $data;
    }

    /**
     * Gestion des fichiers téléversés.
     */
    private function handleImages(Request $request, array $data): array
    {
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('events/posters', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('events/covers', 'public');
        }

        return $data;
    }
}
