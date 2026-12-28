<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityPost;
use App\Models\CommunityRoom;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $query = CommunityPost::with(['user', 'room'])
            ->withCount(['publishedComments', 'reactions'])
            ->latest();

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('room')) {
            $query->where('community_room_id', $request->room);
        }

        $posts = $query->paginate(20)->withQueryString();

        $rooms = CommunityRoom::orderBy('sort_order')->get();

        $statistics = [
            'total' => CommunityPost::count(),
            'published' => CommunityPost::where('status', 'published')->count(),
            'pending' => CommunityPost::where('status', 'pending')->count(),
            'hidden' => CommunityPost::where('status', 'hidden')->count(),
        ];

        return view('admin.community.index', compact(
            'posts',
            'rooms',
            'statistics'
        ));
    }

    public function toggleVisibility(CommunityPost $post)
    {
        $post->status = $post->status === CommunityPost::STATUS_PUBLISHED
            ? CommunityPost::STATUS_HIDDEN
            : CommunityPost::STATUS_PUBLISHED;

        $post->save();

        return back()->with('success', 'Visibilité de la publication mise à jour.');
    }

    public function togglePin(CommunityPost $post)
    {
        $post->is_pinned = ! $post->is_pinned;
        $post->save();

        return back()->with('success', 'Épinglage de la publication mis à jour.');
    }

    public function destroy(CommunityPost $post)
    {
        $post->delete();

        return back()->with('success', 'Publication supprimée.');
    }
}
