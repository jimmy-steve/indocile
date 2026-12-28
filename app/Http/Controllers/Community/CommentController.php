<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, CommunityPost $post)
    {
        $user = $request->user();

        abort_unless($user->isActive(), 403);
        abort_unless($post->status === 'published', 404);
        abort_unless($post->allow_comments, 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:community_comments,id'],
        ]);

        if (!empty($validated['parent_id'])) {
            $parent = CommunityComment::published()
                ->where('community_post_id', $post->id)
                ->findOrFail($validated['parent_id']);
        }

        CommunityComment::create([
            'community_post_id' => $post->id,
            'user_id' => $user->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => $validated['body'],
            'status' => 'published',
        ]);

        return back()->with('success', 'Ton commentaire a été publié.');
    }

    public function destroy(Request $request, CommunityComment $comment)
    {
        $user = $request->user();

        abort_unless(
            $comment->user_id === $user->id || $user->hasRole('admin', 'editor'),
            403
        );

        $comment->delete();

        return back()->with('success', 'Commentaire supprimé.');
    }
}
