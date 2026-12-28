<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\CommunityPost;
use App\Models\CommunityReaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReactionController extends Controller
{
    public function toggle(Request $request, CommunityPost $post)
    {
        $user = $request->user();

        abort_unless($user->isActive(), 403);
        abort_unless($post->status === 'published', 404);

        $validated = $request->validate([
            'type' => ['required', Rule::in(CommunityReaction::TYPES)],
        ]);

        $reaction = CommunityReaction::where('community_post_id', $post->id)
            ->where('user_id', $user->id)
            ->first();

        if ($reaction && $reaction->type === $validated['type']) {
            $reaction->delete();

            $active = false;
        } else {
            CommunityReaction::updateOrCreate(
                [
                    'community_post_id' => $post->id,
                    'user_id' => $user->id,
                ],
                [
                    'type' => $validated['type'],
                ]
            );

            $active = true;
        }

        return back()->with(
            'success',
            $active ? 'Réaction ajoutée.' : 'Réaction retirée.'
        );
    }
}
