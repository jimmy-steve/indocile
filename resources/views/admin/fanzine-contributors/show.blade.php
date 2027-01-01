<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-uppercase">
                <i class="bi bi-person-vcard text-danger me-2"></i>
                Administration / Collaborateurs / Profil
            </span>
        </div>
    </x-slot>

    @include('admin.fanzine-contributors._styles')

    <div class="container-fluid py-4 fz-contributors">

        <div class="fz-heading">
            <div>
                <div class="fz-kicker">Archives indépendantes / Profil</div>
                <h1 class="fz-title">Fiche créateur.</h1>
                <p class="fz-description">
                    Profil et contributions aux publications indépendantes.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.fanzine-contributors.index') }}" class="fz-btn">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>

                <a href="{{ route('admin.fanzine-contributors.edit', $contributor) }}" class="fz-btn fz-btn-primary">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="fz-profile-header mb-4">
            @if ($contributor->avatar)
                <img src="{{ asset('storage/' . $contributor->avatar) }}" alt="{{ $contributor->name }}"
                    class="fz-avatar-large">
            @else
                <div class="fz-avatar-large fz-avatar-placeholder">
                    <i class="bi bi-person-fill fs-1"></i>
                </div>
            @endif

            <div class="flex-grow-1">
                <div class="fz-kicker">Collaborateur indépendant</div>

                <h1 class="fz-title">
                    {{ $contributor->name }}
                </h1>

                <div class="d-flex gap-2 flex-wrap mt-2">
                    <span class="fz-type">
                        {{ $contributor->contributor_type }}
                    </span>

                    <span class="fz-status {{ $contributor->is_active ? 'fz-status-active' : 'fz-status-inactive' }}">
                        {{ $contributor->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="fz-panel mb-4">
                    <h2 class="fz-section-title">Coordonnées</h2>

                    @if ($contributor->email)
                        <div class="mb-3">
                            <div class="fz-info-label">Courriel</div>
                            <div class="fz-info-value">
                                <a href="mailto:{{ $contributor->email }}" class="text-light">
                                    {{ $contributor->email }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($contributor->website)
                        <div class="mb-3">
                            <div class="fz-info-label">Site Web</div>
                            <div class="fz-info-value">
                                <a href="{{ $contributor->website }}" target="_blank" rel="noopener noreferrer"
                                    class="text-light">
                                    {{ $contributor->website }}
                                    <i class="bi bi-box-arrow-up-right small"></i>
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <div class="fz-info-label">Identifiant</div>
                        <div class="fz-info-value">{{ $contributor->slug }}</div>
                    </div>

                    <div>
                        <div class="fz-info-label">Date d'inscription</div>
                        <div class="fz-info-value">
                            {{ $contributor->created_at?->format('d/m/Y') }}
                        </div>
                    </div>
                </div>

                <div class="fz-panel">
                    <h2 class="fz-section-title">Contributions</h2>

                    <div class="fz-stat">
                        <div class="fz-stat-label">Numéros associés</div>
                        <span class="fz-stat-value">
                            {{ $contributor->issues->count() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="fz-panel mb-4">
                    <h2 class="fz-section-title">Biographie</h2>

                    @if ($contributor->biography)
                        <div class="fz-info-value" style="line-height:1.8; white-space:pre-line;">
                            {{ $contributor->biography }}
                        </div>
                    @else
                        <p class="fz-muted">
                            Aucune biographie n'a été ajoutée.
                        </p>
                    @endif
                </div>

                <div class="fz-panel">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <h2 class="fz-section-title mb-0">
                            Numéros auxquels cette personne contribue
                        </h2>

                        <a href="{{ route('admin.fanzine-issues.index') }}" class="fz-btn">
                            Voir tous les numéros
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    @if ($contributor->issues->count())
                        <div class="table-responsive">
                            <table class="fz-table">
                                <thead>
                                    <tr>
                                        <th>Fanzine</th>
                                        <th>Numéro</th>
                                        <th>Rôle</th>
                                        <th>Statut</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($contributor->issues as $issue)
                                        <tr>
                                            <td>
                                                <strong>
                                                    {{ $issue->fanzine?->name ?? 'Fanzine supprimé' }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $issue->title ?: 'Numéro ' . $issue->issue_number }}
                                            </td>

                                            <td>
                                                {{ $issue->pivot->role ?: '—' }}
                                            </td>

                                            <td>
                                                <span class="fz-type">
                                                    {{ \App\Models\FanzineIssue::statuses()[$issue->status] ?? $issue->status }}
                                                </span>
                                            </td>

                                            <td class="text-end">
                                                <a href="{{ route('admin.fanzine-issues.show', $issue) }}"
                                                    class="fz-btn">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="fz-empty">
                            <i class="bi bi-journal-x"></i>
                            <h3 class="h5 fw-bold text-white mt-3">
                                Aucune contribution associée.
                            </h3>
                            <p>
                                Ce collaborateur n'est associé à aucun numéro pour le moment.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
