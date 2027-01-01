<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\DirectoryEntry;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Media;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
            'upcoming' => Event::published()
                ->where('starts_at', '>=', now())
                ->count(),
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
        return view('admin.events.create', array_merge(
            $this->formData(),
            [
                'selectedPosterMedia' => null,
                'selectedCoverMedia' => null,
            ]
        ));
    }

    /**
     * Enregistrement d'un événement.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);

        $categoryIds = $validated['category_ids'] ?? [];
        $artistIds = $validated['artist_ids'] ?? [];

        $posterMediaId = $validated['selected_poster_media_id'] ?? null;
        $coverMediaId = $validated['selected_cover_media_id'] ?? null;

        $data = Arr::except($validated, [
            'category_ids',
            'artist_ids',
            'selected_poster_media_id',
            'selected_cover_media_id',
            'remove_poster_media',
            'remove_cover_media',
        ]);

        $data['author_id'] = $request->user()->id;

        $slug = $data['slug'] ?? null;

        $data['slug'] = $this->makeUniqueSlug(
            filled($slug) ? $slug : $data['name']
        );

        $timezone = $data['timezone'] ?? 'America/Toronto';

        $data['starts_at'] = Carbon::parse(
            $data['starts_at'],
            $timezone
        )->utc();

        $data['ends_at'] = !empty($data['ends_at'])
            ? Carbon::parse($data['ends_at'], $timezone)->utc()
            : null;

        $data = $this->handleVenue($data);

        if ($data['status'] === Event::STATUS_PUBLISHED) {
            $data['published_at'] = now();
        } else {
            $data['published_at'] = null;
        }

        DB::transaction(function () use (
            $data,
            $categoryIds,
            $artistIds,
            $posterMediaId,
            $coverMediaId
        ) {
            $event = Event::create($data);

            $event->categories()->sync($categoryIds);
            $event->artists()->sync($artistIds);

            if ($posterMediaId) {
                $this->attachMediaToCollection(
                    $event,
                    $posterMediaId,
                    'poster'
                );
            }

            if ($coverMediaId) {
                $this->attachMediaToCollection(
                    $event,
                    $coverMediaId,
                    'cover'
                );
            }
        });

        return redirect()
            ->route('admin.events.edit', Event::latest('id')->first())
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
        $event->load([
            'categories',
            'artists',
            'venue',
        ]);

        $selectedPosterMedia = $event
            ->mediaCollection('poster')
            ->first();

        $selectedCoverMedia = $event
            ->mediaCollection('cover')
            ->first();

        return view('admin.events.edit', array_merge(
            [
                'event' => $event,
                'selectedPosterMedia' => $selectedPosterMedia,
                'selectedCoverMedia' => $selectedCoverMedia,
            ],
            $this->formData()
        ));
    }

    /**
     * Mise à jour d'un événement.
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $this->validateEvent($request, $event);

        $categoryIds = $validated['category_ids'] ?? [];
        $artistIds = $validated['artist_ids'] ?? [];

        $posterMediaId = $validated['selected_poster_media_id'] ?? null;
        $coverMediaId = $validated['selected_cover_media_id'] ?? null;

        $removePosterMedia = $request->boolean('remove_poster_media');
        $removeCoverMedia = $request->boolean('remove_cover_media');

        $data = Arr::except($validated, [
            'category_ids',
            'artist_ids',
            'selected_poster_media_id',
            'selected_cover_media_id',
            'remove_poster_media',
            'remove_cover_media',
        ]);

        $slug = $data['slug'] ?? null;

        $data['slug'] = $this->makeUniqueSlug(
            filled($slug) ? $slug : $event->slug,
            $event
        );

        $timezone = $data['timezone'] ?? 'America/Toronto';

        $data['starts_at'] = Carbon::parse(
            $data['starts_at'],
            $timezone
        )->utc();

        $data['ends_at'] = !empty($data['ends_at'])
            ? Carbon::parse($data['ends_at'], $timezone)->utc()
            : null;

        $data = $this->handleVenue($data);

        if ($data['status'] === Event::STATUS_PUBLISHED) {
            $data['published_at'] = $event->published_at ?? now();
        } else {
            $data['published_at'] = null;
        }

        DB::transaction(function () use (
            $event,
            $data,
            $categoryIds,
            $artistIds,
            $posterMediaId,
            $coverMediaId,
            $removePosterMedia,
            $removeCoverMedia
        ) {
            $event->update($data);

            $event->categories()->sync($categoryIds);
            $event->artists()->sync($artistIds);

            if ($posterMediaId) {
                $this->attachMediaToCollection(
                    $event,
                    $posterMediaId,
                    'poster'
                );
            } elseif ($removePosterMedia) {
                $this->detachMediaFromCollection($event, 'poster');
            }

            if ($coverMediaId) {
                $this->attachMediaToCollection(
                    $event,
                    $coverMediaId,
                    'cover'
                );
            } elseif ($removeCoverMedia) {
                $this->detachMediaFromCollection($event, 'cover');
            }
        });

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('success', 'L’événement a été modifié avec succès.');
    }

    /**
     * Suppression logique d'un événement.
     * Les médias restent dans la médiathèque.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'L’événement a été supprimé.');
    }

    /**
     * Données communes aux formulaires.
     */
    private function formData(): array
    {
        return [
            'categories' => EventCategory::active()
                ->ordered()
                ->get(),

            'artists' => Artist::query()
                ->orderBy('name')
                ->get(),

            'venues' => DirectoryEntry::query()
                ->orderBy('name')
                ->get(),

            'mediaLibrary' => $this->availableImages(),
        ];
    }

    /**
     * Images actives de la médiathèque.
     */
    private function availableImages()
    {
        return Media::query()
            ->where('is_archived', false)
            ->where('mime_type', 'like', 'image/%')
            ->latest()
            ->limit(150)
            ->get();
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

            'cover_image_alt' => ['nullable', 'string', 'max:255'],

            'selected_poster_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id')->where(function ($query) {
                    $query->where('is_archived', false)
                        ->where('mime_type', 'like', 'image/%');
                }),
            ],

            'selected_cover_media_id' => [
                'nullable',
                'integer',
                Rule::exists('medias', 'id')->where(function ($query) {
                    $query->where('is_archived', false)
                        ->where('mime_type', 'like', 'image/%');
                }),
            ],

            'remove_poster_media' => ['nullable', 'boolean'],
            'remove_cover_media' => ['nullable', 'boolean'],

            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'distinct', 'exists:event_categories,id'],

            'artist_ids' => ['nullable', 'array'],
            'artist_ids.*' => ['integer', 'distinct', 'exists:artists,id'],
        ]);
    }

    /**
     * Génération d'un slug unique.
     */
    private function makeUniqueSlug(string $value, ?Event $event = null): string
    {
        $baseSlug = Str::slug($value);

        if ($baseSlug === '') {
            $baseSlug = 'evenement';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Event::withTrashed()
            ->where('slug', $slug)
            ->when(
                $event,
                fn($query) => $query->where('id', '!=', $event->id)
            )
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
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
     * Associe un média à une collection de l'événement.
     */
    private function attachMediaToCollection(
        Event $event,
        int $mediaId,
        string $collection
    ): void {
        $media = Media::query()
            ->whereKey($mediaId)
            ->where('is_archived', false)
            ->where('mime_type', 'like', 'image/%')
            ->firstOrFail();

        $altText = $collection === 'cover'
            ? (request()->input('cover_image_alt') ?: $media->alt_text ?: $event->name)
            : ($media->alt_text ?: $event->name);

        $this->deleteCollectionPivot($event, $collection);

        $legacyField = $collection === 'poster' ? 'poster' : 'cover_image';

        $attributes = [
            $legacyField => $media->path,
        ];

        if ($collection === 'cover') {
            $attributes['cover_image_alt'] = $altText;
        }

        $event->forceFill($attributes)->save();

        $event->media()->attach($media->id, [
            'collection_name' => $collection,
            'sort_order' => 0,
            'alt_text_override' => $altText,
            'is_featured' => true,
        ]);
    }

    /**
     * Retire l'association sans supprimer le média.
     */
    private function detachMediaFromCollection(
        Event $event,
        string $collection
    ): void {
        $this->deleteCollectionPivot($event, $collection);

        $attributes = $collection === 'poster'
            ? ['poster' => null]
            : [
                'cover_image' => null,
                'cover_image_alt' => null,
            ];

        $event->forceFill($attributes)->save();
    }

    /**
     * Supprime uniquement les associations d'une collection donnée.
     */
    private function deleteCollectionPivot(
        Event $event,
        string $collection
    ): void {
        DB::table('mediables')
            ->where('mediable_type', $event->getMorphClass())
            ->where('mediable_id', $event->id)
            ->where('collection_name', $collection)
            ->delete();
    }
}
