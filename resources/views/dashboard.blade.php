<x-app-layout>

    <x-slot name="header">
        <div class="ind-dashboard-header container">
            <div>
                <div class="ind-dashboard-eyebrow">
                    <span class="ind-status-dot"></span>
                    INDOCILE / ESPACE MEMBRE
                </div>
                <h1>TABLEAU DE <span>BORD.</span></h1>
                <p>Ton espace de contrôle. Tes découvertes. Ton univers indépendant.</p>
            </div>

            <div class="ind-dashboard-header-actions">
                <span class="ind-dashboard-date">
                    <i class="bi bi-calendar3"></i>
                    {{ now()->translatedFormat('d F Y') }}
                </span>

                <a href="{{ route('home') }}" class="ind-dashboard-site-link">
                    <i class="bi bi-arrow-up-right"></i>
                    VOIR LE SITE
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $hour = now()->hour;

        $greeting = match (true) {
            $hour < 12 => 'BON MATIN',
            $hour < 18 => 'BON APRÈS-MIDI',
            default => 'BON SOIR',
        };
    @endphp

    <div class="ind-dashboard container">

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="ind-dashboard-alert ind-dashboard-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="ind-dashboard-alert ind-dashboard-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- INTRODUCTION --}}
        <section class="ind-dashboard-welcome">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="ind-section-index">001 / TON ESPACE PERSONNEL</div>

                    <h2>{{ $greeting }}, {{ strtoupper($user->name) }}.</h2>

                    <p>
                        Bienvenue dans ton quartier général INDOCILE.
                        Ici, tu peux prendre part aux discussions, publier tes idées,
                        suivre tes contributions et découvrir la culture indépendante.
                    </p>

                    <div class="ind-welcome-actions">
                        <a href="{{ route('community.posts.create') }}" class="ind-action-primary">
                            <i class="bi bi-plus-lg"></i>
                            CRÉER UNE PUBLICATION
                        </a>

                        <a href="{{ route('communaute') }}" class="ind-action-secondary">
                            EXPLORER LA COMMUNAUTÉ
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <div class="ind-member-card">
                        <div class="ind-member-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <div class="ind-member-info">
                            <strong>{{ $user->name }}</strong>
                            <span>MEMBRE INDOCILE</span>
                        </div>

                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATISTIQUES --}}
        <section class="ind-dashboard-stats">
            <div class="row g-3">

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card">
                        <div class="ind-stat-top">
                            <span>PUBLICATIONS</span>
                            <i class="bi bi-newspaper"></i>
                        </div>

                        <div class="ind-stat-value">{{ $totalPosts }}</div>

                        <div class="ind-stat-bottom">
                            {{ $publishedPosts }} PUBLIÉES
                        </div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card ind-stat-red">
                        <div class="ind-stat-top">
                            <span>COMMENTAIRES</span>
                            <i class="bi bi-chat-dots"></i>
                        </div>

                        <div class="ind-stat-value">{{ $totalComments }}</div>

                        <div class="ind-stat-bottom">MES PARTICIPATIONS</div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card">
                        <div class="ind-stat-top">
                            <span>RÉACTIONS</span>
                            <i class="bi bi-heart"></i>
                        </div>

                        <div class="ind-stat-value">{{ $totalReactions }}</div>

                        <div class="ind-stat-bottom">MES INTERACTIONS</div>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="ind-stat-card">
                        <div class="ind-stat-top">
                            <span>EN ATTENTE</span>
                            <i class="bi bi-hourglass-split"></i>
                        </div>

                        <div class="ind-stat-value">{{ $pendingPosts }}</div>

                        <div class="ind-stat-bottom">
                            {{ $hiddenPosts }} MASQUÉES
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="ind-dashboard-main">
            <div class="row g-4">

                {{-- COLONNE PRINCIPALE --}}
                <div class="col-lg-8">

                    {{-- MES PUBLICATIONS --}}
                    <div class="ind-dashboard-section">

                        <div class="ind-dashboard-section-heading">
                            <div>
                                <span class="ind-section-index">002 / MES CONTRIBUTIONS</span>
                                <h3>MES PUBLICATIONS<span>.</span></h3>
                            </div>

                            <a href="{{ route('community.posts.create') }}" class="ind-section-action">
                                <i class="bi bi-plus-lg"></i>
                                PUBLIER
                            </a>
                        </div>

                        @forelse($recentPosts as $post)
                            <article class="ind-post-card">

                                <div class="ind-post-card-top">
                                    <div class="ind-post-room">
                                        <i class="bi bi-chat-square-text"></i>
                                        {{ $post->room?->name ?? 'Communauté' }}
                                    </div>

                                    @if ($post->status === 'published')
                                        <span class="ind-post-status is-published">
                                            <i class="bi bi-check-circle-fill"></i>
                                            PUBLIÉE
                                        </span>
                                    @elseif($post->status === 'pending')
                                        <span class="ind-post-status is-pending">
                                            <i class="bi bi-clock-fill"></i>
                                            EN ATTENTE
                                        </span>
                                    @else
                                        <span class="ind-post-status is-hidden">
                                            <i class="bi bi-eye-slash-fill"></i>
                                            MASQUÉE
                                        </span>
                                    @endif
                                </div>

                                <h4 class="ind-post-title">
                                    {{ $post->title ?: 'Publication sans titre' }}
                                </h4>

                                <p class="ind-post-excerpt">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($post->body), 190) }}
                                </p>

                                @if ($post->image_path)
                                    <div class="ind-post-image">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->image_path) }}"
                                            alt="Image de la publication">
                                    </div>
                                @endif

                                <div class="ind-post-meta">
                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        {{ $post->created_at->translatedFormat('d F Y') }}
                                    </span>

                                    <span>
                                        <i class="bi bi-chat"></i>
                                        {{ $post->comments_count }} commentaires
                                    </span>

                                    <span>
                                        <i class="bi bi-heart"></i>
                                        {{ $post->reactions_count }} réactions
                                    </span>
                                </div>

                                <div class="ind-post-actions">
                                    <a href="{{ route('communaute.posts.show', $post) }}" class="ind-post-button">
                                        <i class="bi bi-eye"></i>
                                        CONSULTER
                                    </a>

                                    <a href="{{ route('community.posts.edit', $post) }}" class="ind-post-button">
                                        <i class="bi bi-pencil-square"></i>
                                        MODIFIER
                                    </a>

                                    <form action="{{ route('community.posts.destroy', $post) }}" method="POST"
                                        onsubmit="return confirm('Veux-tu vraiment supprimer cette publication ?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="ind-post-button is-delete">
                                            <i class="bi bi-trash3"></i>
                                            SUPPRIMER
                                        </button>
                                    </form>
                                </div>

                            </article>

                        @empty

                            <div class="ind-empty-state">
                                <div class="ind-empty-icon">
                                    <i class="bi bi-megaphone"></i>
                                </div>

                                <span class="ind-section-index">TON HISTOIRE COMMENCE ICI</span>

                                <h4>TON ESPACE EST ENCORE SILENCIEUX.</h4>

                                <p>
                                    Tu n'as pas encore publié dans la communauté.
                                    Partage une découverte, lance une discussion ou
                                    fais connaître un projet indépendant.
                                </p>

                                <a href="{{ route('community.posts.create') }}" class="ind-action-primary">
                                    <i class="bi bi-plus-lg"></i>
                                    CRÉER MA PREMIÈRE PUBLICATION
                                </a>
                            </div>
                        @endforelse

                        @if ($totalPosts > 5)
                            <div class="ind-section-footer">
                                <span>{{ $totalPosts }} PUBLICATIONS AU TOTAL</span>
                                <a href="{{ route('communaute') }}">
                                    VOIR LA COMMUNAUTÉ
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        @endif

                    </div>

                    {{-- MES COMMENTAIRES --}}
                    <div class="ind-dashboard-section">

                        <div class="ind-dashboard-section-heading">
                            <div>
                                <span class="ind-section-index">003 / PARTICIPATION</span>
                                <h3>MES COMMENTAIRES<span>.</span></h3>
                            </div>

                            <span class="ind-section-number">
                                {{ $totalComments }} AU TOTAL
                            </span>
                        </div>

                        @forelse($recentComments as $comment)
                            <article class="ind-activity-card">

                                <div class="ind-activity-icon">
                                    <i class="bi bi-chat-left-text"></i>
                                </div>

                                <div class="ind-activity-content">
                                    <div class="ind-activity-date">
                                        {{ $comment->created_at->translatedFormat('d F Y à H:i') }}
                                    </div>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit($comment->body, 180) }}
                                    </p>

                                    @if ($comment->post)
                                        <a href="{{ route('communaute.posts.show', $comment->post) }}">
                                            VOIR LA DISCUSSION
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    @else
                                        <span class="ind-muted-label">Publication indisponible</span>
                                    @endif
                                </div>

                            </article>

                        @empty

                            <div class="ind-empty-compact">
                                <i class="bi bi-chat-square"></i>
                                <p>Tu n'as pas encore participé aux discussions.</p>
                                <a href="{{ route('communaute') }}">TROUVER UNE DISCUSSION</a>
                            </div>
                        @endforelse

                    </div>

                    {{-- MES RÉACTIONS --}}
                    <div class="ind-dashboard-section">

                        <div class="ind-dashboard-section-heading">
                            <div>
                                <span class="ind-section-index">004 / INTERACTIONS</span>
                                <h3>MES RÉACTIONS<span>.</span></h3>
                            </div>

                            <span class="ind-section-number">
                                {{ $totalReactions }} AU TOTAL
                            </span>
                        </div>

                        @forelse($recentReactions as $reaction)
                            <article class="ind-activity-card">

                                <div class="ind-activity-icon is-reaction">
                                    @switch($reaction->type)
                                        @case('love')
                                            <i class="bi bi-heart-fill"></i>
                                        @break

                                        @case('fire')
                                            <i class="bi bi-fire"></i>
                                        @break

                                        @case('idea')
                                            <i class="bi bi-lightbulb-fill"></i>
                                        @break

                                        @default
                                            <i class="bi bi-hand-thumbs-up-fill"></i>
                                    @endswitch
                                </div>

                                <div class="ind-activity-content">
                                    <div class="ind-activity-date">
                                        {{ $reaction->created_at->translatedFormat('d F Y à H:i') }}
                                    </div>

                                    <p>
                                        Tu as envoyé une réaction :
                                        <strong>{{ ucfirst($reaction->type) }}</strong>
                                    </p>

                                    @if ($reaction->post)
                                        <a href="{{ route('communaute.posts.show', $reaction->post) }}">
                                            VOIR LA PUBLICATION
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    @else
                                        <span class="ind-muted-label">Publication indisponible</span>
                                    @endif
                                </div>

                            </article>

                            @empty

                                <div class="ind-empty-compact">
                                    <i class="bi bi-heart"></i>
                                    <p>Aucune réaction pour le moment.</p>
                                    <a href="{{ route('communaute') }}">DÉCOUVRIR LES PUBLICATIONS</a>
                                </div>
                            @endforelse

                        </div>

                    </div>

                    {{-- COLONNE SECONDAIRE --}}
                    <div class="col-lg-4">

                        {{-- COMPTE --}}
                        <div class="ind-dashboard-side-panel">

                            <div class="ind-side-panel-heading">
                                <span>005 / MON COMPTE</span>
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <div class="ind-account-status">
                                <div class="ind-account-status-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>

                                <div>
                                    <strong>{{ $user->isActive() ? 'COMPTE ACTIF' : 'COMPTE INACTIF' }}</strong>
                                    <span>État de ton espace membre.</span>
                                </div>
                            </div>

                            <div class="ind-account-detail">
                                <span>MEMBRE DEPUIS</span>
                                <strong>{{ $user->created_at?->translatedFormat('d F Y') ?? '—' }}</strong>
                            </div>

                            <div class="ind-account-detail">
                                <span>ADRESSE COURRIEL</span>
                                <strong>{{ $user->email }}</strong>
                            </div>

                            <div class="ind-account-detail">
                                <span>VÉRIFICATION</span>
                                <strong>
                                    @if ($user->hasVerifiedEmail())
                                        <span class="ind-verified">VÉRIFIÉ</span>
                                    @else
                                        <span class="ind-unverified">À VÉRIFIER</span>
                                    @endif
                                </strong>
                            </div>

                            <a href="{{ route('profile.edit') }}" class="ind-side-panel-link">
                                GÉRER MON COMPTE
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                        {{-- ACTIVITÉ RÉCENTE --}}
                        <div class="ind-dashboard-side-panel">

                            <div class="ind-side-panel-heading">
                                <span>006 / ACTIVITÉ RÉCENTE</span>
                                <i class="bi bi-activity"></i>
                            </div>

                            @forelse($lastActivity as $activity)
                                <div class="ind-timeline-item">

                                    <div class="ind-timeline-icon">
                                        @if ($activity['type'] === 'publication')
                                            <i class="bi bi-newspaper"></i>
                                        @elseif($activity['type'] === 'commentaire')
                                            <i class="bi bi-chat"></i>
                                        @else
                                            <i class="bi bi-heart"></i>
                                        @endif
                                    </div>

                                    <div class="ind-timeline-content">
                                        <strong>{{ $activity['label'] }}</strong>

                                        <p>
                                            {{ \Illuminate\Support\Str::limit($activity['description'] ?: 'Sans titre', 65) }}
                                        </p>

                                        <span>
                                            {{ $activity['date']?->diffForHumans() }}
                                        </span>

                                        <a href="{{ $activity['url'] }}">CONSULTER</a>
                                    </div>

                                </div>

                            @empty

                                <p class="ind-side-empty">
                                    Tes activités apparaîtront ici lorsque tu participeras à la communauté.
                                </p>
                            @endforelse

                        </div>

                        {{-- STATISTIQUES COMMUNAUTAIRES --}}
                        <div class="ind-dashboard-side-panel">

                            <div class="ind-side-panel-heading">
                                <span>007 / MES CONTRIBUTIONS</span>
                                <i class="bi bi-bar-chart-line"></i>
                            </div>

                            <div class="ind-mini-stat">
                                <span>Publications publiées</span>
                                <strong>{{ $publishedPosts }}</strong>
                            </div>

                            <div class="ind-mini-stat">
                                <span>Publications en attente</span>
                                <strong>{{ $pendingPosts }}</strong>
                            </div>

                            <div class="ind-mini-stat">
                                <span>Publications masquées</span>
                                <strong>{{ $hiddenPosts }}</strong>
                            </div>

                            <div class="ind-mini-stat">
                                <span>Signalements envoyés</span>
                                <strong>{{ $totalReports }}</strong>
                            </div>

                        </div>

                        {{-- CITATION --}}
                        <div class="ind-dashboard-quote">
                            <div class="ind-quote-mark">“</div>

                            <blockquote>
                                Le Web n'a pas été créé pour rentrer dans le rang.
                            </blockquote>

                            <span>LA PHILOSOPHIE INDOCILE</span>
                        </div>

                        {{-- LIENS --}}
                        <div class="ind-dashboard-links">
                            <span class="ind-section-index">008 / LIENS RAPIDES</span>

                            <a href="{{ route('profile.edit') }}">
                                <i class="bi bi-person-gear"></i>
                                Paramètres du profil
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                            <a href="{{ route('community.posts.create') }}">
                                <i class="bi bi-plus-circle"></i>
                                Créer une publication
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                            <a href="{{ route('communaute') }}">
                                <i class="bi bi-people"></i>
                                Communauté
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                            <a href="{{ route('home') }}">
                                <i class="bi bi-house"></i>
                                Retour à l'accueil
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Déconnexion
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </section>

            {{-- FOOTER --}}
            <footer class="ind-dashboard-footer">
                <span>INDOCILE / TON ESPACE, TES RÈGLES.</span>
                <span>LE WEB HORS DES RANGS. © {{ date('Y') }}</span>
            </footer>

        </div>

    </x-app-layout>
