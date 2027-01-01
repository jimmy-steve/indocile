<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityPost;
use App\Models\CommunityComment;
use App\Models\CommunityRoom;
use Illuminate\Http\Request;

class CommunityController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | MODÉRATION DES PUBLICATIONS
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = CommunityPost::with(['user', 'room'])
            ->withCount([
                'publishedComments',
                'reactions',
                'reports',
            ])
            ->latest();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par salon
        if ($request->filled('room')) {
            $query->where('community_room_id', $request->room);
        }

        // Publications
        $posts = $query->paginate(20)->withQueryString();

        // Salons communautaires
        $rooms = CommunityRoom::orderBy('sort_order')->get();

        // Statistiques
        $statistics = [
            'total' => CommunityPost::count(),

            'published' => CommunityPost::where(
                'status',
                CommunityPost::STATUS_PUBLISHED
            )->count(),

            'pending' => CommunityPost::where(
                'status',
                CommunityPost::STATUS_PENDING
            )->count(),

            'hidden' => CommunityPost::where(
                'status',
                CommunityPost::STATUS_HIDDEN
            )->count(),

            'pinned' => CommunityPost::where('is_pinned', true)->count(),
        ];

        return view('admin.community.index', compact(
            'posts',
            'rooms',
            'statistics'
        ));
    }

    public function togglePin(CommunityPost $post)
    {
        $post->is_pinned = ! $post->is_pinned;
        $post->save();

        return back()->with(
            'success',
            'Épinglage de la publication mis à jour.'
        );
    }

    /**
     * Publier / masquer une publication.
     */
    public function toggleVisibility(CommunityPost $post)
    {
        if ($post->status === CommunityPost::STATUS_PUBLISHED) {
            $post->status = CommunityPost::STATUS_HIDDEN;

            $message = 'La publication a été masquée.';
        } else {
            $post->status = CommunityPost::STATUS_PUBLISHED;

            $message = 'La publication est maintenant publiée.';
        }

        $post->save();

        return back()->with('success', $message);
    }

    public function destroy(CommunityPost $post)
    {
        $post->delete();

        return back()->with(
            'success',
            'Publication supprimée.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MODÉRATION INDIVIDUELLE DES COMMENTAIRES
    |--------------------------------------------------------------------------
    */

    public function toggleCommentVisibility(CommunityComment $comment)
    {
        // On limite les changements aux commentaires publiés ou masqués.
        abort_unless(
            in_array($comment->status, ['published', 'hidden'], true),
            422,
            'Ce commentaire ne peut pas être modifié.'
        );

        $comment->status = $comment->status === 'published'
            ? 'hidden'
            : 'published';

        $comment->save();

        return back()->with(
            'success',
            'Visibilité du commentaire mise à jour.'
        );
    }

    public function destroyComment(CommunityComment $comment)
    {
        // SoftDeletes : le commentaire est supprimé sans effacer
        // définitivement son enregistrement dans la base de données.
        $comment->delete();

        return back()->with(
            'success',
            'Commentaire supprimé.'
        );
    }
}
