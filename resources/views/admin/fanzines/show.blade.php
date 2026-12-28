<x-app-layout>
    <x-slot name="header">
        <div class="fw-bold text-uppercase">
            <i class="bi bi-journal-richtext text-danger me-2"></i>
            Administration / Fanzines / {{ $fanzine->name }}
        </div>
    </x-slot>

    @include('admin.fanzines._styles')

    <div class="container-fluid py-4 ind-fanzines-admin">

        <div class="ind-admin-heading">
            <div>
                <div class="ind-kicker">Fiche de publication</div>
                <h1 class="ind-page-title">{{ $fanzine->name }}</h1>
                <p class="ind-admin-description">
                    {{ $fanzine->subtitle ?: 'Publication indépendante' }}
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.fanzines.index') }}" class="ind-btn">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>

                <a href="{{ route('admin.fanzines.edit', $fanzine) }}" class="ind-btn ind-btn-primary">
                    <i class="bi bi-pencil"></i> Modifier
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">

            {{-- Identité --}}
            <div class="col-lg-4">
                <div class="ind-panel h-100">
                    @if ($fanzine->cover_image)
                        <img src="{{ asset('storage/' . $fanzine->cover_image) }}"
                            alt="{{ $fanzine->cover_image_alt ?: $fanzine->name }}" class="w-100 mb-4"
                            style="max-height:450px; object-fit:contain; background:#111;">
                    @else
                        <div class="ind-empty">
                            <i class="bi bi-image"></i>
                            Aucune couverture disponible.
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="ind-status ind-status-{{ $fanzine->status }}">
                            {{ \App\Models\Fanzine::statuses()[$fanzine->status] ?? $fanzine->status }}
                        </span>

                        @if ($fanzine->is_featured)
                            <span class="ind-featured">
                                <i class="bi bi-star-fill"></i> À la une
                            </span>
                        @endif
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.fanzines.edit', $fanzine) }}" class="ind-btn ind-btn-primary">
                            <i class="bi bi-pencil"></i> Modifier cette publication
                        </a>

                        <form action="{{ route('admin.fanzines.featured', $fanzine) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="ind-btn w-100">
                                <i class="bi bi-star"></i>
                                {{ $fanzine->is_featured ? 'Retirer de la une' : 'Mettre à la une' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Informations --}}
            <div class="col-lg-8">
                <div class="ind-panel mb-4">
                    <div class="ind-kicker mb-2">Informations générales</div>
                    <h2 class="h4 fw-bold text-white mb-4">La publication.</h2>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="ind-detail-label">Éditeur / Collectif</div>
                            <div class="ind-detail-value">
                                {{ $fanzine->publisher ?: 'Non renseigné' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Pays / Région</div>
                            <div class="ind-detail-value">
                                {{ $fanzine->country ?: 'Non renseigné' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Langue</div>
                            <div class="ind-detail-value">
                                {{ $fanzine->language ?: 'Non renseignée' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Site Web</div>
                            <div class="ind-detail-value">
                                @if ($fanzine->website)
                                    <a href="{{ $fanzine->website }}" target="_blank" rel="noopener noreferrer"
                                        class="text-danger">
                                        {{ $fanzine->website }}
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                @else
                                    Non renseigné
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Ajouté par</div>
                            <div class="ind-detail-value">
                                {{ $fanzine->author?->name ?? 'Compte indisponible' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Adresse de la fiche</div>
                            <div class="ind-detail-value">
                                <code class="text-danger">{{ $fanzine->slug }}</code>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Consultations</div>
                            <div class="ind-detail-value">
                                {{ number_format($fanzine->views_count ?? 0, 0, ',', ' ') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="ind-detail-label">Date d'ajout</div>
                            <div class="ind-detail-value">
                                {{ $fanzine->created_at?->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <hr class="border-secondary my-4">

                    <div class="ind-detail-label mb-2">Présentation</div>

                    @if ($fanzine->description)
                        <div class="text-white" style="white-space: pre-line;">
                            {{ $fanzine->description }}
                        </div>
                    @else
                        <p class="ind-muted">Aucune présentation n'a été ajoutée.</p>
                    @endif
                </div>

                {{-- Numéros --}}
                <div class="ind-panel">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                        <div>
                            <div class="ind-kicker">Collection</div>
                            <h2 class="h4 fw-bold text-white mb-1">Les numéros.</h2>
                            <div class="ind-muted">
                                {{ $fanzine->issues->count() }} numéro(s) enregistré(s)
                            </div>
                        </div>
                    </div>

                    @if ($fanzine->issues->count())
                        <div class="table-responsive">
                            <table class="ind-table">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Titre</th>
                                        <th>Publication</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($fanzine->issues as $issue)
                                        <tr>
                                            <td>
                                                <strong>
                                                    #{{ str_pad($issue->issue_number, 3, '0', STR_PAD_LEFT) }}
                                                </strong>
                                            </td>

                                            <td>
                                                <span class="text-white fw-bold">
                                                    {{ $issue->title }}
                                                </span>

                                                @if ($issue->volume_number)
                                                    <div class="ind-muted">
                                                        Volume {{ $issue->volume_number }}
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $issue->published_at?->format('d/m/Y') ?? 'Non daté' }}
                                            </td>

                                            <td>
                                                <span class="ind-status ind-status-{{ $issue->status }}">
                                                    {{ \App\Models\FanzineIssue::statuses()[$issue->status] ?? $issue->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="ind-empty">
                            <i class="bi bi-journal-plus"></i>
                            <h3 class="h5 fw-bold text-white">Aucun numéro pour le moment.</h3>
                            <p>Cette publication existe, mais sa collection reste à construire.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
