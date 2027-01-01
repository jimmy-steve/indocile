<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommunityPost;
use App\Models\CommunityRoom;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommunityPostController extends Controller
{
    /**
     * Liste des publications.
     */
    public function index(Request $request): View
    {
        $query = CommunityPost::query()
            ->with(['room', 'user', 'media'])
            ->withCount(['comments', 'reactions', 'reports']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('room')) {
            $query->where('community_room_id', $request->room);
        }

        $posts = $query->latest()->paginate(15)->withQueryString();

        $rooms = CommunityRoom::orderBy('name')->get();

        $statistics = [
            'total' => CommunityPost::count(),
            'published' => CommunityPost::where('status', CommunityPost::STATUS_PUBLISHED)->count(),
            'pending' => CommunityPost::where('status', CommunityPost::STATUS_PENDING)->count(),
            'hidden' => CommunityPost::where('status', CommunityPost::STATUS_HIDDEN)->count(),
            'pinned' => CommunityPost::where('is_pinned', true)->count(),
        ];

        return view('admin.community-posts.index', compact(
            'posts',
            'rooms',
            'statistics'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $post = new CommunityPost();

        $rooms = CommunityRoom::active()
            ->orderBy('name')
            ->get();

        $statuses = CommunityPost::statuses();

        $mediaLibrary = Media::images()
            ->where('is_archived', false)
            ->latest()
            ->get();

        $selectedCoverMedia = null;

        return view('admin.community-posts.create', compact(
            'post',
            'rooms',
            'statuses',
            'mediaLibrary',
            'selectedCoverMedia'
        ));
    }

    /**
     * Enregistrement d'une publication.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $media = $this->findSelectedMedia(
            $validated['selected_cover_media_id'] ?? null
        );

        DB::transaction(function () use ($request, $validated, $media) {
            $post = CommunityPost::create([
                'community_room_id' => $validated['community_room_id'],
                'user_id' => auth()->id(),
                'title' => $validated['title'] ?? null,
                'body' => $validated['body'],
                'link_url' => $validated['link_url'] ?? null,
                'status' => $validated['status'],
                'is_pinned' => $request->boolean('is_pinned'),
                'allow_comments' => $request->boolean('allow_comments'),
            ]);

            if ($media) {
                $this->attachCoverMedia($post, $media);
            }
        });

        return redirect()
            ->route('admin.community.index')
            ->with('success', 'La publication a été créée.');
    }

    /**
     * Affichage d'une publication.
     */
    public function show(CommunityPost $post): View
    {
        $post->load([
            'room',
            'user',
            'media',
            'comments.user',
            'reactions',
            'reports',
        ]);

        return view('admin.community-posts.show', compact('post'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(CommunityPost $post): View
    {
        $post->load(['room', 'user', 'media']);

        $rooms = CommunityRoom::active()
            ->orderBy('name')
            ->get();

        $statuses = CommunityPost::statuses();

        $mediaLibrary = Media::images()
            ->where('is_archived', false)
            ->latest()
            ->get();

        $selectedCoverMedia = $post->mediaCollection('cover')->first();

        return view('admin.community-posts.edit', compact(
            'post',
            'rooms',
            'statuses',
            'mediaLibrary',
            'selectedCoverMedia'
        ));
    }

    /**
     * Mise à jour d'une publication.
     */
    public function update(Request $request, CommunityPost $post): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $media = $this->findSelectedMedia(
            $validated['selected_cover_media_id'] ?? null
        );

        DB::transaction(function () use ($request, $validated, $post, $media) {
            $post->update([
                'community_room_id' => $validated['community_room_id'],
                'title' => $validated['title'] ?? null,
                'body' => $validated['body'],
                'link_url' => $validated['link_url'] ?? null,
                'status' => $validated['status'],
                'is_pinned' => $request->boolean('is_pinned'),
                'allow_comments' => $request->boolean('allow_comments'),
            ]);

            if ($media) {
                $this->attachCoverMedia($post, $media);
            } elseif ($request->boolean('remove_cover_media')) {
                $this->removeCoverMedia($post);
            }
        });

        return redirect()
            ->route('admin.community-posts.edit', ['post' => $post->id])
            ->with('success', 'La publication a été mise à jour.');
    }

    /**
     * Suppression d'une publication.
     */
    public function destroy(CommunityPost $post): RedirectResponse
    {
        // La suppression est douce : le fichier de la médiathèque
        // n'est jamais supprimé.
        $post->delete();

        return redirect()
            ->route('admin.community.index')
            ->with('success', 'La publication a été retirée.');
    }

    /**
     * Règles de validation communes.
     */
    private function validationRules(): array
    {
        return [
            'community_room_id' => [
                'required',
                'integer',
                Rule::exists('community_rooms', 'id'),
            ],
            'title' => ['nullable', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:2', 'max:5000'],
            'link_url' => ['nullable', 'url', 'max:2048'],
            'status' => [
                'required',
                Rule::in(array_keys(CommunityPost::statuses())),
            ],
            'is_pinned' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'selected_cover_media_id' => [
                'nullable',
                'integer',
                'exists:medias,id',
            ],
            'remove_cover_media' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Récupère une image active de la médiathèque.
     */
    private function findSelectedMedia(?int $mediaId): ?Media
    {
        if (!$mediaId) {
            return null;
        }

        return Media::images()
            ->where('is_archived', false)
            ->findOrFail($mediaId);
    }

    /**
     * Associe la couverture à la publication.
     */
    private function attachCoverMedia(
        CommunityPost $post,
        Media $media
    ): void {
        $post->mediaCollection('cover')->detach();

        $post->media()->attach($media->id, [
            'collection_name' => 'cover',
            'sort_order' => 0,
            'alt_text_override' => $media->alt_text,
            'is_featured' => true,
        ]);
    }

    /**
     * Retire la couverture sans supprimer le média.
     */
    private function removeCoverMedia(CommunityPost $post): void
    {
        $post->mediaCollection('cover')->detach();
    }
}
