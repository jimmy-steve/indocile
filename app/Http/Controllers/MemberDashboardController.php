<?php

namespace App\Http\Controllers;

use App\Models\CommunityPost;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | PUBLICATIONS
        |--------------------------------------------------------------------------
        */

        $postsQuery = $user->communityPosts();

        $totalPosts = (clone $postsQuery)->count();

        $publishedPosts = (clone $postsQuery)
            ->where('status', CommunityPost::STATUS_PUBLISHED)
            ->count();

        $pendingPosts = (clone $postsQuery)
            ->where('status', CommunityPost::STATUS_PENDING)
            ->count();

        $hiddenPosts = (clone $postsQuery)
            ->where('status', CommunityPost::STATUS_HIDDEN)
            ->count();

        $recentPosts = $user->communityPosts()
            ->with('room')
            ->withCount(['comments', 'reactions'])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | COMMENTAIRES
        |--------------------------------------------------------------------------
        */

        $totalComments = $user->communityComments()->count();

        $recentComments = $user->communityComments()
            ->with([
                'post.room',
                'parent',
            ])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RÉACTIONS
        |--------------------------------------------------------------------------
        */

        $totalReactions = $user->communityReactions()->count();

        $recentReactions = $user->communityReactions()
            ->with('post.room')
            ->latest()
            ->take(5)
            ->get();

        $reactionBreakdown = $user->communityReactions()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        /*
        |--------------------------------------------------------------------------
        | SIGNALEMENTS
        |--------------------------------------------------------------------------
        */

        $totalReports = $user->communityReports()->count();

        $pendingReports = $user->communityReports()
            ->where('status', 'pending')
            ->count();

        $reviewedReports = $user->communityReports()
            ->where('status', 'reviewed')
            ->count();

        $resolvedReports = $user->communityReports()
            ->where('status', 'resolved')
            ->count();

        $dismissedReports = $user->communityReports()
            ->where('status', 'dismissed')
            ->count();

        $recentReports = $user->communityReports()
            ->with([
                'post',
                'comment.post',
                'reviewer',
            ])
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | ACTIVITÉ RÉCENTE
        |--------------------------------------------------------------------------
        */

        $lastActivity = collect()
            ->concat($recentPosts->map(function ($item) {
                return [
                    'type' => 'publication',
                    'label' => 'Publication créée',
                    'description' => $item->title,
                    'date' => $item->created_at,
                    'url' => route('communaute.posts.show', $item),
                ];
            }))
            ->concat($recentComments->map(function ($item) {
                return [
                    'type' => 'commentaire',
                    'label' => 'Commentaire ajouté',
                    'description' => $item->body,
                    'date' => $item->created_at,
                    'url' => $item->post
                        ? route('communaute.posts.show', $item->post)
                        : route('communaute'),
                ];
            }))
            ->concat($recentReactions->map(function ($item) {
                return [
                    'type' => 'reaction',
                    'label' => 'Réaction envoyée',
                    'description' => ucfirst($item->type),
                    'date' => $item->created_at,
                    'url' => $item->post
                        ? route('communaute.posts.show', $item->post)
                        : route('communaute'),
                ];
            }))
            ->sortByDesc('date')
            ->take(8)
            ->values();

        return view('dashboard', compact(
            'user',

            'totalPosts',
            'publishedPosts',
            'pendingPosts',
            'hiddenPosts',
            'recentPosts',

            'totalComments',
            'recentComments',

            'totalReactions',
            'recentReactions',
            'reactionBreakdown',

            'totalReports',
            'pendingReports',
            'reviewedReports',
            'resolvedReports',
            'dismissedReports',
            'recentReports',

            'lastActivity'
        ));
    }
}
