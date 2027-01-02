<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicEventController extends Controller
{
    /**
     * Répertoire public des événements.
     */
    public function index(Request $request): View
    {
        $period = $request->input('period', 'upcoming');
        $search = $request->input('search');
        $category = $request->input('category');

        $eventsQuery = Event::query()
            ->published()
            ->with(['categories', 'artists', 'venue']);

        // Période
        if ($period === 'past') {
            $eventsQuery->where(function ($query) {
                $query->where('ends_at', '<', now())
                    ->orWhere(function ($subQuery) {
                        $subQuery->whereNull('ends_at')
                            ->where('starts_at', '<', now());
                    });
            });
        } elseif ($period === 'week') {
            $eventsQuery->whereBetween('starts_at', [
                now()->startOfDay(),
                now()->addDays(7)->endOfDay(),
            ]);
        } elseif ($period === 'month') {
            $eventsQuery->whereBetween('starts_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ]);
        } else {
            // Par défaut : événements à venir
            $eventsQuery->where(function ($query) {
                $query->whereNull('ends_at')
                    ->where('starts_at', '>=', now())
                    ->orWhere('ends_at', '>=', now());
            });
        }

        // Recherche
        $eventsQuery->search($search);

        // Catégorie
        if ($category) {
            $eventsQuery->whereHas('categories', function ($query) use ($category) {
                $query->where('slug', $category);
            });
        }

        $events = $eventsQuery
            ->orderBy('starts_at', $period === 'past' ? 'desc' : 'asc')
            ->paginate(12)
            ->withQueryString();

        // Événements vedettes à venir
        $featuredEvents = Event::query()
            ->published()
            ->featured()
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->where('starts_at', '>=', now())
                    ->orWhere('ends_at', '>=', now());
            })
            ->with(['categories', 'venue'])
            ->orderBy('starts_at')
            ->take(3)
            ->get();

        $categories = EventCategory::query()
            ->orderBy('name')
            ->get();

        return view('pages.agenda.index', compact(
            'events',
            'featuredEvents',
            'categories',
            'period',
            'search',
            'category'
        ));
    }

    /**
     * Fiche publique d'un événement.
     */
    public function show(Event $event): View
    {
        $event = Event::query()
            ->published()
            ->with([
                'author',
                'categories',
                'artists',
                'venue',
            ])
            ->whereKey($event->getKey())
            ->firstOrFail();

        // Comptabiliser les consultations
        $event->increment('views_count');

        $relatedEvents = Event::query()
            ->published()
            ->where('id', '!=', $event->id)
            ->where('starts_at', '>=', now())
            ->with(['categories', 'venue'])
            ->orderBy('starts_at')
            ->take(3)
            ->get();

        return view('pages.agenda.show', compact(
            'event',
            'relatedEvents'
        ));
    }
}
