<x-app-layout>

    <x-slot name="header">
        <div class="container-fluid ind-admin-header">
            <div>
                <span class="ind-eyebrow">INDOCILE / QUARTIER GÉNÉRAL</span>
                <h1>PROFILS MEMBRES</h1>
                <p>La communauté, ses membres et leurs profils publics.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Retour au quartier général
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4 ind-admin-members">

        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-4">

            <div class="col-6 col-xl">
                <div class="ind-member-stat">
                    <span>MEMBRES</span>
                    <strong>{{ $stats['total'] ?? 0 }}</strong>
                    <i class="bi bi-people"></i>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="ind-member-stat">
                    <span>EN ATTENTE</span>
                    <strong>{{ $stats['pending'] ?? 0 }}</strong>
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="ind-member-stat">
                    <span>APPROUVÉS</span>
                    <strong>{{ $stats['approved'] ?? 0 }}</strong>
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="ind-member-stat">
                    <span>REFUSÉS</span>
                    <strong>{{ $stats['rejected'] ?? 0 }}</strong>
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>

            <div class="col-6 col-xl">
                <div class="ind-member-stat">
                    <span>DÉSACTIVÉS</span>
                    <strong>{{ $stats['suspended'] ?? 0 }}</strong>
                    <i class="bi bi-person-lock"></i>
                </div>
            </div>

        </div>

        {{-- EN-TÊTE --}}
        <div class="ind-members-heading mb-4">
            <div>
                <span class="ind-eyebrow">GESTION DE LA COMMUNAUTÉ</span>
                <h2>Les profils</h2>
                <p>Consulte les informations et l'activité des membres inscrits.</p>
            </div>

            <div class="ind-members-count">
                {{ $members->total() }} PROFIL(S)
            </div>
        </div>

        {{-- FILTRES --}}
        <div class="ind-members-filters mb-4">
            <form method="GET" action="{{ route('admin.members.index') }}" class="row g-3">

                <div class="col-lg-6">
                    <label for="search" class="form-label">RECHERCHER UN MEMBRE</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" name="search" id="search" class="form-control"
                            placeholder="Nom, courriel ou nom d'utilisateur..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-lg-3">
                    <label for="status" class="form-label">STATUT DU COMPTE</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="pending" @selected(request('status') === 'pending')>En attente</option>
                        <option value="approved" @selected(request('status') === 'approved')>Approuvé</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Refusé</option>
                    </select>
                </div>

                <div class="col-lg-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-dark flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>Filtrer
                    </button>

                    <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>
        </div>

        {{-- LISTE DES MEMBRES --}}
        <div class="ind-members-table-wrapper">

            <div class="ind-members-table-title">
                <div>
                    <span class="ind-eyebrow">RÉPERTOIRE INTERNE</span>
                    <h3>Annuaire des membres</h3>
                </div>
                <i class="bi bi-person-lines-fill"></i>
            </div>

            <div class="table-responsive">
                <table class="table ind-members-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>MEMBRE</th>
                            <th>PROFIL</th>
                            <th>INSCRIPTION</th>
                            <th>STATUT</th>
                            <th>VISIBILITÉ</th>
                            <th class="text-end">GESTION</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($members as $member)
                            @php
                                $profile = $member->memberProfile;

                                $statusLabels = [
                                    'pending' => 'En attente',
                                    'approved' => 'Approuvé',
                                    'rejected' => 'Refusé',
                                ];

                                $statusClasses = [
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                ];

                                $status = $member->approval_status;
                            @endphp

                            <tr>

                                <td>
                                    <div class="ind-member-identity">

                                        <div class="ind-member-avatar">
                                            @if ($profile?->avatar_path)
                                                <img src="{{ asset('storage/' . $profile->avatar_path) }}"
                                                    alt="{{ $member->name }}">
                                            @else
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            @endif
                                        </div>

                                        <div>
                                            <strong>{{ $member->name }}</strong>
                                            <small>{{ $member->email }}</small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    @if ($profile)
                                        <strong>{{ $profile->display_name ?: $profile->username }}</strong>

                                        <small class="d-block text-muted">
                                            {{ '@' . $profile->username }}
                                        </small>
                                    @else
                                        <span class="text-muted">Profil incomplet</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $member->created_at?->format('d/m/Y') ?? '—' }}</strong>
                                    <small class="d-block text-muted">
                                        {{ $member->created_at?->diffForHumans() ?? '' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="ind-status ind-status-{{ $statusClasses[$status] ?? 'secondary' }}">
                                        {{ $statusLabels[$status] ?? ucfirst($status ?? 'Inconnu') }}
                                    </span>
                                </td>

                                <td>
                                    @if (!$member->is_active)
                                        <span class="text-danger">
                                            <i class="bi bi-lock-fill me-1"></i>Désactivé
                                        </span>
                                    @elseif($profile?->is_public)
                                        <span class="text-success">
                                            <i class="bi bi-eye me-1"></i>Public
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="bi bi-eye-slash me-1"></i>Privé
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="{{ route('admin.members.show', $member) }}"
                                            class="btn btn-sm btn-outline-primary" title="Consulter le profil">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.members.edit', $member) }}"
                                            class="btn btn-sm btn-dark" title="Modifier le profil">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="ind-members-empty">
                                        <i class="bi bi-people"></i>
                                        <h4>Aucun membre trouvé</h4>
                                        <p>
                                            Aucun profil ne correspond à tes critères de recherche.
                                        </p>
                                        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-primary">
                                            Réinitialiser les filtres
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            @if ($members->hasPages())
                <div class="ind-members-pagination">
                    {{ $members->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </div>

</x-app-layout>
