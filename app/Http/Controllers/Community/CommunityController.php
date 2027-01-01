<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\CommunityRoom;
use App\Models\User;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    /**
     * Page principale de la communauté.
     */
    public function index()
    {
        return $this->communityPage();
    }

    /**
     * Afficher les publications d'un salon.
     * On conserve la même identité visuelle que la page principale.
     */
    public function room(CommunityRoom $room)
    {
        abort_unless($room->is_active, 404);

        return $this->communityPage($room);
    }

    /**
     * Afficher une publication et ses commentaires.
     */
    public function show(CommunityPost $post)
    {
        $user = auth()->user();

        $canViewHidden = $user && (
            $post->user_id === $user->id ||
            $user->hasRole('admin', 'editor')
        );

        if (
            $post->status !== CommunityPost::STATUS_PUBLISHED &&
            !$canViewHidden
        ) {
            abort(404);
        }

        $post->load([
            'user',
            'room',

            'comments' => function ($query) {
                $query
                    ->whereNull('parent_id')
                    ->where('status', 'published')
                    ->with([
                        'user',
                        'replies' => function ($replyQuery) {
                            $replyQuery
                                ->where('status', 'published')
                                ->with('user')
                                ->orderBy('created_at');
                        },
                    ])
                    ->orderBy('created_at');
            },
        ]);

        $post->loadCount([
            'publishedComments',
            'reactions',
        ]);

        // Réactions regroupées par type.
        $reactionCounts = $post->reactions()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        // Réaction du membre actuellement connecté.
        $userReaction = $user
            ? $post->reactions()
            ->where('user_id', $user->id)
            ->first()
            : null;

        return view('pages.community.post', compact(
            'post',
            'userReaction',
            'reactionCounts'
        ));
    }

    /**
     * Préparer les données de la page communautaire.
     */
    private function communityPage(?CommunityRoom $currentRoom = null)
    {
        $rooms = CommunityRoom::active()
            ->withCount('publishedPosts')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $postsQuery = CommunityPost::published()
            ->whereHas('room', function ($query) {
                $query->where('is_active', true);
            })
            ->with(['user', 'room'])
            ->withCount([
                'publishedComments',
                'reactions',
            ]);

        if ($currentRoom) {
            $postsQuery->where('community_room_id', $currentRoom->id);
        }

        $posts = $postsQuery
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $featuredPosts = CommunityPost::published()
            ->where('is_pinned', true)
            ->whereHas('room', function ($query) {
                $query->where('is_active', true);
            })
            ->with(['user', 'room'])
            ->withCount([
                'publishedComments',
                'reactions',
            ])
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'members' => User::where('is_active', true)->count(),

            'posts' => CommunityPost::published()
                ->whereHas('room', fn($query) => $query->where('is_active', true))
                ->count(),

            'comments' => CommunityComment::published()
                ->whereHas('post', function ($query) {
                    $query->published()
                        ->whereHas('room', fn($room) => $room->where('is_active', true));
                })
                ->count(),

            'rooms' => $rooms->count(),
        ];

        return view('pages.communaute', compact(
            'rooms',
            'posts',
            'featuredPosts',
            'stats',
            'currentRoom'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CENTRE DE MODÉRATION DES COMMENTAIRES
    |--------------------------------------------------------------------------
    */
}
