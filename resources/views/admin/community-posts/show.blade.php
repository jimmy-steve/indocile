<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="text-danger fw-bold small" style="letter-spacing:.16em">INDOCILE / COMMUNAUTÉ</span>
                <h1 class="fw-black mb-1">FICHE PUBLICATION</h1>
                <p class="text-muted mb-0">Détails et interactions communautaires.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.community-posts.index') }}" class="btn btn-outline-dark">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
                <a href="{{ route('admin.community-posts.edit', ['post' => $post->id]) }}" class="btn btn-danger">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $cover = $post->mediaCollection('cover')->first();
        $imageUrl = $cover?->url ?? ($post->image_path ? asset('storage/' . $post->image_path) : null);
    @endphp

    <style>
        .cp-show-panel {
            background: #fff;
            border: 1px solid #e8e1d8;
            padding: 24px;
        }

        .cp-show-kicker {
            color: #e45b36;
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .15em;
        }

        .cp-show-title {
            font-weight: 900;
            letter-spacing: -.04em;
        }

        .cp-show-image {
            width: 100%;
            max-height: 440px;
            object-fit: cover;
        }

        .cp-show-stat {
            background: #191919;
            color: #fff;
            padding: 18px;
            height: 100%;
        }

        .cp-show-stat small {
            display: block;
            color: #aaa;
            text-transform: uppercase;
            font-size: .68rem;
        }

        .cp-show-stat strong {
            font-size: 1.8rem;
            font-weight: 900;
        }
    </style>

    <div class="container-fluid py-4">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="cp-show-stat">
                    <small>Commentaires</small>
                    <strong>{{ $post->comments->count() }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="cp-show-stat">
                    <small>Réactions</small>
                    <strong>{{ $post->reactions->count() }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="cp-show-stat">
                    <small>Signalements</small>
                    <strong>{{ $post->reports->count() }}</strong>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="cp-show-stat">
                    <small>État</small>
                    <strong class="fs-5">
                        {{ \App\Models\CommunityPost::statuses()[$post->status] ?? $post->status }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cp-show-panel mb-4">
                    <span class="cp-show-kicker">PUBLICATION / CONTENU</span>

                    <h2 class="cp-show-title mt-2 mb-3">
                        {{ $post->title ?: 'Publication sans titre' }}
                    </h2>

                    <div class="text-muted small mb-3">
                        <i class="bi bi-person me-1"></i>
                        {{ $post->user?->name ?? 'Utilisateur supprimé' }}
                        <span class="mx-2">·</span>
                        <i class="bi bi-grid me-1"></i>
                        {{ $post->room?->name ?? 'Salon supprimé' }}
                        <span class="mx-2">·</span>
                        {{ $post->created_at?->format('d/m/Y à H:i') }}
                    </div>

                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $cover?->alt_text ?? '' }}"
                            class="cp-show-image rounded mb-4">
                    @endif

                    <div class="fs-6" style="white-space:pre-wrap; overflow-wrap:anywhere">{{ $post->body }}</div>

                    @if ($post->link_url)
                        <hr>
                        <a href="{{ $post->link_url }}" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-box-arrow-up-right me-1"></i>
                            {{ $post->link_url }}
                        </a>
                    @endif
                </div>

                <div class="cp-show-panel">
                    <span class="cp-show-kicker">CONVERSATION</span>
                    <h3 class="h5 fw-bold mt-2 mb-3">Commentaires</h3>

                    @forelse($post->comments as $comment)
                        <div class="border-bottom py-3">
                            <div class="d-flex justify-content-between flex-wrap gap-2">
                                <strong>{{ $comment->user?->name ?? 'Utilisateur supprimé' }}</strong>
                                <small class="text-muted">
                                    {{ $comment->created_at?->format('d/m/Y à H:i') }}
                                </small>
                            </div>
                            <p class="mb-2 mt-2">{{ $comment->body }}</p>
                            <span class="badge bg-secondary">
                                {{ $comment->status ?? 'Commentaire' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Aucun commentaire pour cette publication.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cp-show-panel mb-4">
                    <span class="cp-show-kicker">PARAMÈTRES</span>
                    <h3 class="h5 fw-bold mt-2 mb-3">État de publication</h3>

                    <p>
                        <strong>Statut :</strong><br>
                        {{ \App\Models\CommunityPost::statuses()[$post->status] ?? $post->status }}
                    </p>

                    <p>
                        <strong>Épinglée :</strong>
                        {{ $post->is_pinned ? 'Oui' : 'Non' }}
                    </p>

                    <p>
                        <strong>Commentaires :</strong>
                        {{ $post->allow_comments ? 'Activés' : 'Désactivés' }}
                    </p>

                    <p class="mb-0">
                        <strong>Dernière modification :</strong><br>
                        {{ $post->updated_at?->format('d/m/Y à H:i') }}
                    </p>
                </div>

                <div class="cp-show-panel">
                    <span class="cp-show-kicker">MODÉRATION</span>
                    <h3 class="h5 fw-bold mt-2 mb-3">Signalements</h3>

                    @forelse($post->reports as $report)
                        <div class="border-bottom py-2">
                            <strong class="small">
                                {{ $report->user?->name ?? 'Membre' }}
                            </strong>
                            <p class="small text-muted mb-1">
                                {{ $report->reason ?? ($report->description ?? 'Signalement') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Aucun signalement.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('admin.community-posts.destroy', ['post' => $post->id]) }}"
                    class="mt-4" onsubmit="return confirm('Supprimer cette publication ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i> Supprimer la publication
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
