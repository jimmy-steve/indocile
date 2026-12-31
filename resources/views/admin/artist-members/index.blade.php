<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-uppercase small text-muted">
                    INDOCILE / QUARTIER GÉNÉRAL
                </div>
                <h2 class="h4 mb-0">
                    Membres / {{ $artist->name }}
                </h2>
            </div>

            <a href="{{ route('admin.artists.index') }}" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left"></i>
                Retour aux artistes
            </a>
        </div>
    </x-slot>

    <main class="container-fluid py-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase">
                    Gestion du groupe
                </div>
                <h3 class="h5 mb-1">{{ $artist->name }}</h3>
                <p class="mb-0">
                    Membres actuels et historique des collaborations.
                </p>
            </div>

            <a href="{{ route('admin.artists.members.create', $artist) }}" class="btn btn-dark">
                <i class="bi bi-plus-lg"></i>
                Ajouter un membre
            </a>
        </div>

        @php
            $currentCount = $memberships->getCollection()->where('is_current', true)->count();
        @endphp

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-uppercase">
                            Associations affichées
                        </div>
                        <div class="fs-3 fw-bold">
                            {{ $memberships->total() }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-uppercase">
                            Page actuelle
                        </div>
                        <div class="fs-3 fw-bold">
                            {{ $memberships->currentPage() }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="small text-uppercase">
                            Groupe
                        </div>
                        <div class="fs-5 fw-bold">
                            {{ $artist->name }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <strong>Composition et historique</strong>
            </div>

            <div class="card-body p-0">

                @forelse($memberships as $membership)
                    <div class="p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                            <div class="d-flex gap-3 align-items-start">

                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                    style="width:48px;height:48px;flex-shrink:0;">
                                    <i class="bi bi-person fs-4"></i>
                                </div>

                                <div>
                                    <h5 class="mb-1">
                                        {{ $membership->member->name ?? 'Artiste supprimé' }}
                                    </h5>

                                    <div class="small">
                                        {{ $membership->pivot->role ?? ($membership->role ?? 'Membre') }}
                                    </div>

                                    @if ($membership->instrument)
                                        <div class="small mt-1">
                                            <i class="bi bi-music-note"></i>
                                            {{ $membership->instrument }}
                                        </div>
                                    @endif

                                    <div class="small mt-2">
                                        @if ($membership->joined_at)
                                            Depuis le
                                            {{ \Carbon\Carbon::parse($membership->joined_at)->format('d/m/Y') }}
                                        @endif

                                        @if ($membership->left_at)
                                            — Départ :
                                            {{ \Carbon\Carbon::parse($membership->left_at)->format('d/m/Y') }}
                                        @endif
                                    </div>

                                    @if ($membership->notes)
                                        <p class="small mb-0 mt-2">
                                            {{ $membership->notes }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 flex-wrap">

                                @if ($membership->is_current)
                                    <span class="badge bg-success">
                                        Membre actuel
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Ancien membre
                                    </span>
                                @endif

                                <a href="{{ route('admin.artists.members.edit', [$artist, $membership]) }}"
                                    class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-pencil"></i>
                                    Modifier
                                </a>

                                <form method="POST"
                                    action="{{ route('admin.artists.members.destroy', [$artist, $membership]) }}"
                                    onsubmit="return confirm('Supprimer cette association de membre ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="text-center py-5">
                        <i class="bi bi-people fs-1 text-muted"></i>
                        <h5 class="mt-3">Aucun membre enregistré</h5>
                        <p class="text-muted">
                            Commence par ajouter les membres de ce groupe.
                        </p>

                        <a href="{{ route('admin.artists.members.create', $artist) }}" class="btn btn-dark">
                            Ajouter le premier membre
                        </a>
                    </div>
                @endforelse

            </div>

            @if ($memberships->hasPages())
                <div class="card-footer bg-white">
                    {{ $memberships->links() }}
                </div>
            @endif
        </div>

    </main>

</x-app-layout>
