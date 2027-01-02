<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\View\View;

class PublicArtistController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Répertoire public des artistes
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $artists = Artist::query()
            ->published()
            ->with([
                'author',
                'genresRelation',
            ])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('pages.artistes.index', compact('artists'));
    }

    /*
    |--------------------------------------------------------------------------
    | Fiche individuelle d'un artiste
    |--------------------------------------------------------------------------
    */

    public function show(Artist $artist): View
    {
        $artist = Artist::query()
            ->published()
            ->with([
                'author',
                'genresRelation',
                'publishedAlbums',
                'currentMembers',
            ])
            ->whereKey($artist->getKey())
            ->firstOrFail();

        $relatedArtists = Artist::query()
            ->published()
            ->with(['genresRelation'])
            ->where('id', '!=', $artist->id)
            ->when(
                $artist->type,
                fn($query) => $query->where('type', $artist->type)
            )
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('pages.artistes.show', compact(
            'artist',
            'relatedArtists'
        ));
    }
}
