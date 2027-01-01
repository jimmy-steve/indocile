<x-app-layout>

    <x-slot name="header">
        <div class="ind-notifications-header container">
            <div>
                <span class="ind-eyebrow">INDOCILE / QUARTIER GÉNÉRAL</span>
                <h1>ALERTES <span>ADMIN.</span></h1>
                <p>Surveillance des activités, créations et contributions de la plateforme.</p>
            </div>

            @if ($stats['unread'] > 0)
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-check2-all"></i>
                        Tout marquer comme lu
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <main class="container ind-notifications-page">

        {{-- STATISTIQUES --}}
        <section class="ind-notifications-stats">
            <div class="ind-notification-stat">
                <span>TOTAL</span>
                <strong>{{ $stats['total'] }}</strong>
            </div>

            <div class="ind-notification-stat">
                <span>À CONSULTER</span>
                <strong>{{ $stats['unread'] }}</strong>
            </div>

            <div class="ind-notification-stat">
                <span>TRAITÉES</span>
                <strong>{{ $stats['read'] }}</strong>
            </div>
        </section>

        {{-- FILTRES --}}
        <nav class="ind-notification-filters">
            <a href="{{ route('admin.notifications.index') }}" class="{{ request('status') === null ? 'active' : '' }}">
                Toutes
            </a>

            <a href="{{ route('admin.notifications.index', ['status' => 'unread']) }}"
                class="{{ request('status') === 'unread' ? 'active' : '' }}">
                Non lues
            </a>

            <a href="{{ route('admin.notifications.index', ['status' => 'read']) }}"
                class="{{ request('status') === 'read' ? 'active' : '' }}">
                Lues
            </a>
        </nav>

        {{-- ALERTES --}}
        <section class="ind-notification-list">

            @forelse ($notifications as $notification)

                @php
                    $data = $notification->data ?? [];
                    $context = data_get($data, 'context', []);

                    $title = data_get($data, 'title', 'Nouvelle activité');
                    $message = data_get($data, 'message', 'Une activité nécessite ton attention.');
                    $icon = data_get($data, 'icon', 'bi-activity');

                    $name = data_get($context, 'name');
                    $label = data_get($context, 'label');
                    $description = data_get($context, 'description');
                    $creatorName = data_get($context, 'creator_name');
                    $createdAt = data_get($context, 'created_at');

                    $model = data_get($context, 'model');
                    $modelId = data_get($context, 'model_id');

                    $url = data_get($data, 'url');

                    $isUnread = !$notification->read_at;
                @endphp

                <article class="ind-notification-item {{ $isUnread ? 'is-unread' : 'is-read' }}">

                    {{-- ICÔNE --}}
                    <div class="ind-notification-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    {{-- CONTENU --}}
                    <div class="ind-notification-content">

                        <div class="ind-notification-meta">
                            <span class="ind-notification-state">
                                {{ $isUnread ? 'À TRAITER' : 'CONSULTÉE' }}
                            </span>

                            <time datetime="{{ $notification->created_at->toIso8601String() }}">
                                <i class="bi bi-clock"></i>
                                {{ $notification->created_at->diffForHumans() }}
                            </time>
                        </div>

                        <h3>{{ $title }}</h3>

                        <p class="ind-notification-message">
                            {{ $message }}
                        </p>

                        {{-- INFORMATIONS SUR LE CONTENU --}}
                        @if ($name || $label || $description || $creatorName || $createdAt)
                            <div class="ind-notification-details">

                                @if ($name)
                                    <div class="ind-notification-detail">
                                        <span class="ind-detail-label">
                                            <i class="bi bi-card-heading"></i>
                                            CONTENU CRÉÉ
                                        </span>
                                        <strong>{{ $name }}</strong>
                                    </div>
                                @endif

                                @if ($label)
                                    <div class="ind-notification-detail">
                                        <span class="ind-detail-label">
                                            <i class="bi bi-collection"></i>
                                            TYPE DE CONTENU
                                        </span>
                                        <strong>{{ $label }}</strong>
                                    </div>
                                @endif

                                @if ($creatorName)
                                    <div class="ind-notification-detail">
                                        <span class="ind-detail-label">
                                            <i class="bi bi-person"></i>
                                            CRÉÉ PAR
                                        </span>
                                        <strong>{{ $creatorName }}</strong>
                                    </div>
                                @endif

                                @if ($description)
                                    <div class="ind-notification-detail ind-notification-detail-description">
                                        <span class="ind-detail-label">
                                            <i class="bi bi-text-paragraph"></i>
                                            DESCRIPTION
                                        </span>
                                        <p>{{ $description }}</p>
                                    </div>
                                @endif

                                @if ($createdAt)
                                    <div class="ind-notification-detail">
                                        <span class="ind-detail-label">
                                            <i class="bi bi-calendar3"></i>
                                            DATE DE CRÉATION
                                        </span>
                                        <strong>{{ $createdAt }}</strong>
                                    </div>
                                @endif

                                @if ($model)
                                    <div class="ind-notification-detail">
                                        <span class="ind-detail-label">
                                            <i class="bi bi-database"></i>
                                            RÉFÉRENCE
                                        </span>
                                        <strong>
                                            {{ $model }}
                                            @if ($modelId)
                                                #{{ $modelId }}
                                            @endif
                                        </strong>
                                    </div>
                                @endif

                            </div>
                        @endif

                        {{-- ACTIONS --}}
                        <div class="ind-notification-actions">

                            @if (is_string($url) && str_starts_with($url, '/') && !str_starts_with($url, '//'))
                                <a href="{{ $url }}" class="ind-notification-action">
                                    <i class="bi bi-arrow-up-right"></i>
                                    Consulter le contenu
                                </a>
                            @endif

                            @if ($isUnread)
                                <form method="POST"
                                    action="{{ route('admin.notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="ind-notification-action">
                                        <i class="bi bi-check2"></i>
                                        Marquer comme traité
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}"
                                onsubmit="return confirm('Supprimer cette notification ?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="ind-notification-delete">
                                    <i class="bi bi-trash3"></i>
                                    Supprimer
                                </button>
                            </form>

                        </div>

                    </div>
                </article>

            @empty

                <div class="ind-notifications-empty">
                    <i class="bi bi-shield-check"></i>
                    <h2>AUCUNE ALERTE.</h2>
                    <p>Aucune activité à signaler pour le moment.</p>
                </div>

            @endforelse

        </section>

        <div class="ind-notifications-pagination">
            {{ $notifications->withQueryString()->links() }}
        </div>

    </main>

</x-app-layout>
