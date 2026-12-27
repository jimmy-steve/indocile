<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">
                    INDOCILE / QUARTIER GÉNÉRAL
                </div>
                <h1 class="h2 fw-bold mb-0">
                    ADMINISTRATION<span class="text-danger">.</span>
                </h1>
                <p class="text-muted mb-0">
                    Centre de contrôle de la plateforme.
                </p>
            </div>

            <span class="badge bg-danger">
                ESPACE ADMINISTRATEUR
            </span>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        <div class="row g-3 mb-4">

            @foreach ([['Utilisateurs', $statistics['users'], 'bi-people'], ['Comptes actifs', $statistics['active_users'], 'bi-person-check'], ['Administrateurs', $statistics['admins'], 'bi-shield-lock'], ['Éditeurs', $statistics['editors'], 'bi-pencil-square']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small text-uppercase">
                                    {{ $stat[0] }}
                                </span>

                                <i class="bi {{ $stat[2] }} text-danger fs-4"></i>
                            </div>

                            <div class="display-6 fw-bold mt-2">
                                {{ $stat[1] }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <div class="row g-4">

            <div class="col-xl-8">

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent py-3">
                        <h2 class="h5 fw-bold mb-0">
                            UTILISATEURS RÉCENTS
                        </h2>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Utilisateur</th>
                                    <th>Rôle</th>
                                    <th>Statut</th>
                                    <th>Inscription</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentUsers as $user)
                                    <tr>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                            <div class="small text-muted">
                                                {{ $user->email }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $user->role?->name ?? 'Non attribué' }}
                                        </td>

                                        <td>
                                            @if ($user->is_active)
                                                <span class="badge bg-success">
                                                    Actif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Désactivé
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $user->created_at?->format('d/m/Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            Aucun utilisateur.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div class="col-xl-4">

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent py-3">
                        <h2 class="h5 fw-bold mb-0">
                            RÉPARTITION DES RÔLES
                        </h2>
                    </div>

                    <div class="card-body">
                        @foreach ($roles as $role)
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <span>{{ $role->name }}</span>
                                <strong>{{ $role->users_count }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
