<x-app-layout>

    <x-slot name="header">
        <div class="container-fluid ind-member-admin-header">
            <div>
                <span class="ind-punk-kicker">INDOCILE / ARCHIVES HUMAINES /
                    #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span>
                <h1>FICHE <span>MEMBRE</span></h1>
            </div>

            <a href="{{ route('admin.members.index') }}" class="ind-punk-back">
                <i class="bi bi-arrow-left"></i> RETOUR AUX MEMBRES
            </a>
        </div>
    </x-slot>

    @php
        $profile = $member->memberProfile;

        $statuses = [
            'pending' => ['EN ATTENTE', 'warning'],
            'approved' => ['APPROUVÉ', 'success'],
            'rejected' => ['REFUSÉ', 'danger'],
        ];

        $status = $statuses[$member->approval_status] ?? ['INCONNU', 'secondary'];

        $socialLinks = $profile?->social_links ?? [];

        $socialLabels = [
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'youtube' => 'YouTube',
            'tiktok' => 'TikTok',
            'bandcamp' => 'Bandcamp',
            'spotify' => 'Spotify',
            'website' => 'Site personnel',
        ];
    @endphp

    <div class="container-fluid ind-punk-member-show py-4">

        {{-- BANDEAU PRINCIPAL --}}
        <section class="ind-punk-profile-cover">

            <div class="ind-punk-cover-stamp">DOSSIER<br>MEMBRE</div>

            <div class="ind-punk-profile-identity">

                <div class="ind-punk-profile-avatar">
                    @if ($profile?->avatar_path)
                        <img src="{{ asset('storage/' . $profile->avatar_path) }}" alt="{{ $member->name }}">
                    @else
                        <span>{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                    @endif
                </div>

                <div class="ind-punk-profile-title">
                    <span class="ind-punk-kicker">IDENTITÉ NUMÉRIQUE</span>
                    <h2>{{ $profile?->display_name ?: $member->name }}</h2>
                    <p class="ind-punk-username">
                        {{ '@' . ($profile?->username ?? 'profil-incomplet') }}
                    </p>

                    <div class="ind-punk-profile-badges">
                        <span class="ind-punk-status ind-punk-status-{{ $status[1] }}">
                            {{ $status[0] }}
                        </span>

                        @if ($member->is_active)
                            <span class="ind-punk-status ind-punk-status-active">COMPTE ACTIF</span>
                        @else
                            <span class="ind-punk-status ind-punk-status-inactive">COMPTE DÉSACTIVÉ</span>
                        @endif

                        @if ($profile?->is_public)
                            <span class="ind-punk-status ind-punk-status-public">PROFIL PUBLIC</span>
                        @else
                            <span class="ind-punk-status ind-punk-status-private">PROFIL PRIVÉ</span>
                        @endif
                    </div>
                </div>

            </div>

            <div class="ind-punk-cover-bottom">
                <span>MEMBRE DEPUIS {{ $member->created_at?->format('d / m / Y') }}</span>
                <span>INDOCILE — 100 % INDÉPENDANT</span>
            </div>

        </section>

        {{-- ACTIONS --}}
        <div class="ind-punk-action-bar">
            <div>
                <span class="ind-punk-kicker">INTERVENTION ADMINISTRATIVE</span>
                <strong>GESTION DU DOSSIER</strong>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.members.edit', $member) }}" class="ind-punk-button ind-punk-button-red">
                    <i class="bi bi-pencil-square"></i> MODIFIER LE PROFIL
                </a>

                <a href="{{ route('admin.members.index') }}" class="ind-punk-button">
                    <i class="bi bi-people"></i> ANNUAIRE
                </a>
            </div>
        </div>

        {{-- STATISTIQUES --}}
        <div class="row g-3 ind-punk-stat-grid">

            <div class="col-6 col-xl-3">
                <div class="ind-punk-stat">
                    <span>PUBLICATIONS</span>
                    <strong>{{ $member->communityPosts()->count() }}</strong>
                    <i class="bi bi-megaphone"></i>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ind-punk-stat">
                    <span>COMMENTAIRES</span>
                    <strong>{{ $member->communityComments()->count() }}</strong>
                    <i class="bi bi-chat-left-text"></i>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ind-punk-stat">
                    <span>RÉACTIONS</span>
                    <strong>{{ $member->communityReactions()->count() }}</strong>
                    <i class="bi bi-heart"></i>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="ind-punk-stat">
                    <span>ANCIENNETÉ</span>
                    <strong>{{ $member->created_at?->diffInDays(now()) ?? 0 }}</strong>
                    <small>JOURS</small>
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>

        </div>

        <div class="row g-4 mt-1">

            {{-- COLONNE PRINCIPALE --}}
            <div class="col-xl-8">

                {{-- BIOGRAPHIE --}}
                <section class="ind-punk-panel mb-4">

                    <div class="ind-punk-panel-heading">
                        <span>01 / PRÉSENTATION</span>
                        <i class="bi bi-person-badge"></i>
                    </div>

                    <div class="ind-punk-panel-body">
                        <h3>QUI EST CE MEMBRE ?</h3>

                        @if ($profile?->biography)
                            <p class="ind-punk-biography">{{ $profile->biography }}</p>
                        @else
                            <div class="ind-punk-empty">
                                AUCUNE BIOGRAPHIE FOURNIE.
                            </div>
                        @endif
                    </div>

                </section>

                {{-- INFORMATIONS DU PROFIL --}}
                <section class="ind-punk-panel mb-4">

                    <div class="ind-punk-panel-heading">
                        <span>02 / INFORMATIONS PUBLIQUES</span>
                        <i class="bi bi-card-list"></i>
                    </div>

                    <div class="ind-punk-panel-body">

                        <div class="ind-punk-info-grid">

                            <div class="ind-punk-info">
                                <span>NOM D'AFFICHAGE</span>
                                <strong>{{ $profile?->display_name ?: 'Non renseigné' }}</strong>
                            </div>

                            <div class="ind-punk-info">
                                <span>NOM D'UTILISATEUR</span>
                                <strong>{{ $profile?->username ? '@' . $profile->username : 'Non renseigné' }}</strong>
                            </div>

                            <div class="ind-punk-info">
                                <span>COURRIEL DU COMPTE</span>
                                <strong>{{ $member->email }}</strong>
                            </div>

                            <div class="ind-punk-info">
                                <span>SITE WEB</span>
                                @if ($profile?->website)
                                    <a href="{{ $profile->website }}" target="_blank" rel="noopener">
                                        {{ $profile->website }}
                                    </a>
                                @else
                                    <strong>Non renseigné</strong>
                                @endif
                            </div>

                        </div>

                    </div>

                </section>

                {{-- RÉSEAUX SOCIAUX --}}
                <section class="ind-punk-panel mb-4">

                    <div class="ind-punk-panel-heading">
                        <span>03 / PRÉSENCE EN LIGNE</span>
                        <i class="bi bi-share"></i>
                    </div>

                    <div class="ind-punk-panel-body">

                        @if (count($socialLinks))
                            <div class="ind-punk-social-list">
                                @foreach ($socialLinks as $key => $url)
                                    @if ($url)
                                        <a href="{{ $url }}" target="_blank" rel="noopener">
                                            <span>{{ $socialLabels[$key] ?? ucfirst($key) }}</span>
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div class="ind-punk-empty">
                                AUCUN LIEN SOCIAL ASSOCIÉ À CE PROFIL.
                            </div>
                        @endif

                    </div>

                </section>

                {{-- HISTORIQUE --}}
                <section class="ind-punk-panel mb-4">

                    <div class="ind-punk-panel-heading">
                        <span>04 / HISTORIQUE DU COMPTE</span>
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div class="ind-punk-panel-body">

                        @forelse($member->memberStatusHistories()->with('administrator')->latest()->get() as $history)
                            <div class="ind-punk-history-item">
                                <div class="ind-punk-history-marker"></div>

                                <div>
                                    <strong>
                                        {{ strtoupper($history->new_status) }}
                                    </strong>

                                    <p>{{ $history->note ?: 'Aucune note administrative.' }}</p>

                                    <small>
                                        {{ $history->created_at?->format('d/m/Y à H:i') }}
                                        —
                                        {{ $history->administrator?->name ?? 'Système' }}
                                    </small>
                                </div>
                            </div>

                        @empty

                            <div class="ind-punk-empty">
                                AUCUN HISTORIQUE DISPONIBLE.
                            </div>
                        @endforelse

                    </div>

                </section>

            </div>

            {{-- COLONNE LATÉRALE --}}
            <div class="col-xl-4">

                <section class="ind-punk-side-card mb-4">

                    <span class="ind-punk-kicker">DOSSIER ADMINISTRATIF</span>
                    <h3>ÉTAT DU COMPTE</h3>

                    <div class="ind-punk-side-line">
                        <span>Statut</span>
                        <strong>{{ $status[0] }}</strong>
                    </div>

                    <div class="ind-punk-side-line">
                        <span>Activation</span>
                        <strong>{{ $member->is_active ? 'ACTIF' : 'INACTIF' }}</strong>
                    </div>

                    <div class="ind-punk-side-line">
                        <span>Rôle</span>
                        <strong>{{ $member->role?->name ?? 'Non attribué' }}</strong>
                    </div>

                    <div class="ind-punk-side-line">
                        <span>Courriel vérifié</span>
                        <strong>{{ $member->email_verified_at ? 'OUI' : 'NON' }}</strong>
                    </div>

                    <div class="ind-punk-side-line">
                        <span>Approbation</span>
                        <strong>{{ $member->approved_at?->format('d/m/Y') ?? 'Non approuvé' }}</strong>
                    </div>

                    @if ($member->approval_note)
                        <div class="ind-punk-note">
                            <span>NOTE ADMINISTRATIVE</span>
                            {{ $member->approval_note }}
                        </div>
                    @endif

                    <a href="{{ route('admin.members.edit', $member) }}"
                        class="ind-punk-button ind-punk-button-red w-100 mt-3">
                        MODIFIER LE DOSSIER
                    </a>

                </section>

                <section class="ind-punk-warning-card">
                    <span>ATTENTION / ADMINISTRATION</span>
                    <i class="bi bi-exclamation-triangle"></i>
                    <h3>RESPONSABILITÉ ÉDITORIALE</h3>
                    <p>
                        Les informations de ce dossier sont réservées à l'équipe
                        administrative d'INDOCILE.
                    </p>
                </section>

            </div>

        </div>

    </div>

</x-app-layout>
