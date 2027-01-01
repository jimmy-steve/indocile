<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\CommunityPost;
use App\Models\CommunityRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $rooms = CommunityRoom::active()->get();

        return view('community.posts.create', compact('rooms'));
    }

    /**
     * Enregistrer une publication.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        abort_unless($user->isActive(), 403);

        $validated = $request->validate([
            'community_room_id' => ['required', 'exists:community_rooms,id'],
            'title' => ['nullable', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:2', 'max:5000'],
            'link_url' => ['nullable', 'url', 'max:2048'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $room = CommunityRoom::active()
            ->findOrFail($validated['community_room_id']);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('community/posts', 'public');
        }

        $post = CommunityPost::create([
            'community_room_id' => $room->id,
            'user_id' => $user->id,
            'title' => $validated['title'] ?? null,
            'body' => $validated['body'],
            'link_url' => $validated['link_url'] ?? null,
            'image_path' => $imagePath,
            'status' => CommunityPost::STATUS_PUBLISHED,
            'is_pinned' => false,
            'allow_comments' => true,
        ]);

        return redirect()
            ->route('communaute.posts.show', $post)
            ->with('success', 'Publication envoyée. Fais circuler les idées !');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Request $request, CommunityPost $post): View
    {
        $user = $request->user();

        abort_unless(
            $post->user_id === $user->id || $user->hasRole('admin', 'editor'),
            403
        );

        $rooms = CommunityRoom::active()->get();

        return view('community.posts.edit', compact('post', 'rooms'));
    }

    /**
     * Mettre à jour une publication.
     */
    public function update(Request $request, CommunityPost $post)
    {
        $user = $request->user();

        abort_unless(
            $post->user_id === $user->id || $user->hasRole('admin', 'editor'),
            403
        );

        abort_unless($user->isActive(), 403);

        $validated = $request->validate([
            'community_room_id' => ['required', 'exists:community_rooms,id'],
            'title' => ['nullable', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:2', 'max:5000'],
            'link_url' => ['nullable', 'url', 'max:2048'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        CommunityRoom::active()
            ->findOrFail($validated['community_room_id']);

        $data = [
            'community_room_id' => $validated['community_room_id'],
            'title' => $validated['title'] ?? null,
            'body' => $validated['body'],
            'link_url' => $validated['link_url'] ?? null,
        ];

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }

            $data['image_path'] = $request->file('image')
                ->store('community/posts', 'public');
        }

        $post->update($data);

        return redirect()
            ->route('communaute.posts.show', $post)
            ->with('success', 'Publication mise à jour.');
    }

    /**
     * Supprimer une publication.
     */
    public function destroy(Request $request, CommunityPost $post)
    {
        $user = $request->user();

        abort_unless(
            $post->user_id === $user->id || $user->hasRole('admin', 'editor'),
            403
        );

        abort_unless($user->isActive(), 403);

        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Publication retirée du quartier.');
    }
}
