<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityComment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommunityCommentController extends Controller
{
    /**
     * Afficher et filtrer les commentaires de la communauté.
     */
    public function index(Request $request): View
    {
        $query = CommunityComment::withTrashed()
            ->with([
                'user',
                'post.user',
                'post.room',
                'parent.user',
            ])
            ->withCount('reports')
            ->latest();

        /*
        |--------------------------------------------------------------------------
        | Recherche
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('body', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })

                    ->orWhereHas('post', function ($postQuery) use ($search) {
                        $postQuery->withTrashed()
                            ->where('title', 'like', "%{$search}%");
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filtre par statut
        |--------------------------------------------------------------------------
        */

        $status = $request->get('status', 'all');

        if ($status === 'deleted') {
            $query->onlyTrashed();
        } else {
            $query->whereNull('deleted_at');

            if (in_array($status, ['published', 'hidden', 'pending'], true)) {
                $query->where('status', $status);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Filtre des commentaires signalés
        |--------------------------------------------------------------------------
        */

        if ($request->get('reported') === 'yes') {
            $query->has('reports');
        }

        /*
        |--------------------------------------------------------------------------
        | Résultats
        |--------------------------------------------------------------------------
        */

        $comments = $query
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Statistiques
        |--------------------------------------------------------------------------
        */

        $statistics = [
            'total' => CommunityComment::withTrashed()->count(),

            'published' => CommunityComment::where('status', 'published')
                ->count(),

            'pending' => CommunityComment::where('status', 'pending')
                ->count(),

            'hidden' => CommunityComment::where('status', 'hidden')
                ->count(),

            'deleted' => CommunityComment::onlyTrashed()->count(),

            'reported' => CommunityComment::whereHas('reports')
                ->count(),
        ];

        return view('admin.comments.index', compact(
            'comments',
            'statistics'
        ));
    }

    /**
     * Publier ou masquer un commentaire.
     */
    public function toggleVisibility(
        CommunityComment $comment
    ): RedirectResponse {

        if ($comment->trashed()) {
            return back()->with(
                'error',
                'Impossible de modifier un commentaire supprimé.'
            );
        }

        $comment->status = $comment->status === 'published'
            ? 'hidden'
            : 'published';

        $comment->save();

        return back()->with(
            'success',
            $comment->status === 'published'
                ? 'Le commentaire est maintenant visible.'
                : 'Le commentaire a été masqué.'
        );
    }

    /**
     * Supprimer un commentaire.
     */
    public function destroy(
        CommunityComment $comment
    ): RedirectResponse {

        if ($comment->trashed()) {
            return back()->with(
                'error',
                'Ce commentaire est déjà supprimé.'
            );
        }

        $comment->delete();

        return back()->with(
            'success',
            'Le commentaire a été supprimé.'
        );
    }
}
