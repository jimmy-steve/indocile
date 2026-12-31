<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\ArtistMembership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ArtistMemberController extends Controller
{
    /**
     * Affiche les membres et l'historique d'un groupe.
     */
    public function index(Artist $artist): View
    {
        abort_unless($artist->type === Artist::TYPE_GROUP, 404);

        $memberships = $artist->memberships()
            ->with('member')
            ->orderByDesc('is_current')
            ->orderBy('sort_order')
            ->paginate(20);

        return view('admin.artist-members.index', compact(
            'artist',
            'memberships'
        ));
    }

    /**
     * Formulaire d'ajout d'un membre.
     */
    public function create(Artist $artist): View
    {
        abort_unless($artist->type === Artist::TYPE_GROUP, 404);

        $artists = Artist::query()
            ->where('type', Artist::TYPE_SOLO)
            ->where('id', '!=', $artist->id)
            ->orderBy('name')
            ->get();

        return view('admin.artist-members.create', compact(
            'artist',
            'artists'
        ));
    }

    /**
     * Enregistre une période de participation.
     */
    public function store(Request $request, Artist $artist): RedirectResponse
    {
        abort_unless($artist->type === Artist::TYPE_GROUP, 404);

        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:artists,id'],
            'role' => ['nullable', 'string', 'max:100'],
            'instrument' => ['nullable', 'string', 'max:150'],
            'joined_at' => ['nullable', 'date'],
            'left_at' => ['nullable', 'date', 'after_or_equal:joined_at'],
            'is_current' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $member = Artist::findOrFail($validated['member_id']);

        if ($member->type !== Artist::TYPE_SOLO) {
            throw ValidationException::withMessages([
                'member_id' => 'Seuls les artistes individuels peuvent être ajoutés comme membres.',
            ]);
        }

        $isCurrent = $request->boolean('is_current');

        if ($isCurrent && !empty($validated['left_at'])) {
            throw ValidationException::withMessages([
                'left_at' => 'Un membre actuel ne peut pas avoir de date de départ.',
            ]);
        }

        if ($isCurrent) {
            $alreadyMember = ArtistMembership::query()
                ->where('group_id', $artist->id)
                ->where('member_id', $member->id)
                ->where('is_current', true)
                ->exists();

            if ($alreadyMember) {
                throw ValidationException::withMessages([
                    'member_id' => 'Cet artiste est déjà membre actuel de ce groupe.',
                ]);
            }
        }

        ArtistMembership::create([
            'group_id' => $artist->id,
            'member_id' => $member->id,
            'role' => $validated['role'] ?? null,
            'instrument' => $validated['instrument'] ?? null,
            'joined_at' => $validated['joined_at'] ?? null,
            'left_at' => $validated['left_at'] ?? null,
            'is_current' => $isCurrent,
            'sort_order' => $validated['sort_order'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.artists.members.index', $artist)
            ->with('success', 'Le membre a été ajouté à l’historique du groupe.');
    }

    /**
     * Formulaire de modification d'une période.
     */
    public function edit(
        Artist $artist,
        ArtistMembership $membership
    ): View {
        abort_unless($artist->type === Artist::TYPE_GROUP, 404);
        abort_unless($membership->group_id === $artist->id, 404);

        $artists = Artist::query()
            ->where('type', Artist::TYPE_SOLO)
            ->orderBy('name')
            ->get();

        return view('admin.artist-members.edit', compact(
            'artist',
            'membership',
            'artists'
        ));
    }

    /**
     * Met à jour une période de participation.
     */
    public function update(
        Request $request,
        Artist $artist,
        ArtistMembership $membership
    ): RedirectResponse {
        abort_unless($artist->type === Artist::TYPE_GROUP, 404);
        abort_unless($membership->group_id === $artist->id, 404);

        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:artists,id'],
            'role' => ['nullable', 'string', 'max:100'],
            'instrument' => ['nullable', 'string', 'max:150'],
            'joined_at' => ['nullable', 'date'],
            'left_at' => ['nullable', 'date', 'after_or_equal:joined_at'],
            'is_current' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $member = Artist::findOrFail($validated['member_id']);

        if ($member->type !== Artist::TYPE_SOLO) {
            throw ValidationException::withMessages([
                'member_id' => 'Seuls les artistes individuels peuvent être ajoutés comme membres.',
            ]);
        }

        if ($request->boolean('is_current') && !empty($validated['left_at'])) {
            throw ValidationException::withMessages([
                'left_at' => 'Un membre actuel ne peut pas avoir de date de départ.',
            ]);
        }

        $membership->update([
            'member_id' => $member->id,
            'role' => $validated['role'] ?? null,
            'instrument' => $validated['instrument'] ?? null,
            'joined_at' => $validated['joined_at'] ?? null,
            'left_at' => $validated['left_at'] ?? null,
            'is_current' => $request->boolean('is_current'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.artists.members.index', $artist)
            ->with('success', 'L’historique du membre a été mis à jour.');
    }

    /**
     * Supprime une période d'association.
     */
    public function destroy(
        Artist $artist,
        ArtistMembership $membership
    ): RedirectResponse {
        abort_unless($artist->type === Artist::TYPE_GROUP, 404);
        abort_unless($membership->group_id === $artist->id, 404);

        $membership->delete();

        return redirect()
            ->route('admin.artists.members.index', $artist)
            ->with('success', 'L’association a été supprimée.');
    }
}
