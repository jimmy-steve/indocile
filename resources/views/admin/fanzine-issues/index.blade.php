<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-uppercase small text-danger fw-bold">INDOCILE / PUBLICATIONS</div>
                <h1 class="h3 mb-0">Numéros de fanzines</h1>
                <p class="text-secondary mb-0">La collection éditoriale indépendante.</p>
            </div>

            <a href="{{ route('admin.fanzine-issues.create') }}" class="ind-btn ind-btn-primary">
                <i class="bi bi-plus-lg"></i> Ajouter un numéro
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-3 mb-4">
            @foreach ([['Total des numéros', $statistics['total'], 'bi-journal-richtext'], ['Publiés', $statistics['published'], 'bi-check-circle'], ['Brouillons', $statistics['drafts'], 'bi-pencil-square'], ['Gratuits', $statistics['free'], 'bi-gift']] as [$label, $value, $icon])
                <div class="col-6 col-xl-3">
                    <div class="issue-stat-card">
                        <i class="bi {{ $icon }}"></i>
                        <div>
                            <strong>{{ $value }}</strong>
                            <span>{{ $label }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="issue-panel mb-4">
            <form method="GET" action="{{ route('admin.fanzine-issues.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="form-label">Recherche</label>
                        <input type="search" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Titre, numéro ou fanzine...">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Fanzine</label>
                        <select name="fanzine_id" class="form-select">
                            <option value="">Tous les fanzines</option>
                            @foreach ($fanzines as $fanzine)
                                <option value="{{ $fanzine->id }}" @selected(request('fanzine_id') == $fanzine->id)>
                                    {{ $fanzine->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label">Statut</label>
                        <select name="status" class="form-select">
                            <option value="">Tous les statuts</option>
                            @foreach (\App\Models\FanzineIssue::statuses() as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button class="ind-btn ind-btn-primary flex-grow-1">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('admin.fanzine-issues.index') }}" class="ind-btn">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="issue-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <div class="issue-kicker">ARCHIVES ÉDITORIALES</div>
                    <h2 class="h5 mb-0">Tous les numéros</h2>
                </div>
                <span class="text-secondary small">{{ $issues->total() }} résultat(s)</span>
            </div>

            @forelse($issues as $issue)
                <div class="issue-list-item">
                    <div class="issue-list-cover">
                        @if ($issue->cover_image)
                            <img src="{{ asset('storage/' . $issue->cover_image) }}"
                                alt="{{ $issue->cover_image_alt ?: $issue->title }}">
                        @else
                            <i class="bi bi-journal-richtext"></i>
                        @endif
                    </div>

                    <div class="issue-list-content">
                        <div class="issue-kicker">{{ $issue->fanzine?->name ?? 'Fanzine inconnu' }}</div>

                        <h3>
                            {{ $issue->title ?: 'Volume ' . $issue->volume_number . ' — Numéro ' . $issue->issue_number }}
                        </h3>

                        <div class="issue-meta">
                            <span>Vol. {{ $issue->volume_number }}</span>
                            <span>Nº {{ $issue->issue_number }}</span>

                            @if ($issue->published_at)
                                <span>{{ $issue->published_at->format('d/m/Y') }}</span>
                            @endif

                            <span>{{ $issue->contributors_count }} collaborateur(s)</span>
                        </div>

                        <div class="mt-2 d-flex flex-wrap gap-2">
                            <span class="issue-status issue-status-{{ $issue->status }}">
                                {{ \App\Models\FanzineIssue::statuses()[$issue->status] ?? $issue->status }}
                            </span>

                            @if ($issue->is_free)
                                <span class="issue-tag">Gratuit</span>
                            @else
                                <span class="issue-tag">Payant</span>
                            @endif

                            @if ($issue->pdf_file)
                                <span class="issue-tag"><i class="bi bi-file-pdf"></i> PDF</span>
                            @endif
                        </div>
                    </div>

                    <div class="issue-list-actions">
                        <a href="{{ route('admin.fanzine-issues.show', $issue) }}" class="ind-btn" title="Consulter">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('admin.fanzine-issues.edit', $issue) }}" class="ind-btn" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form method="POST" action="{{ route('admin.fanzine-issues.destroy', $issue) }}"
                            onsubmit="return confirm('Retirer ce numéro du répertoire ?')">
                            @csrf
                            @method('DELETE')
                            <button class="ind-btn issue-delete-btn" title="Supprimer">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-journal-x display-3 text-secondary"></i>
                    <h3 class="h5 mt-3">Aucun numéro pour le moment</h3>
                    <p class="text-secondary">Commence à bâtir les archives des publications indépendantes.</p>
                    <a href="{{ route('admin.fanzine-issues.create') }}" class="ind-btn ind-btn-primary">
                        Ajouter le premier numéro
                    </a>
                </div>
            @endforelse

            <div class="mt-4">
                {{ $issues->links() }}
            </div>
        </div>
    </div>

    <style>
        .issue-stat-card,
        .issue-panel {
            background: #1b1b1b;
            border: 1px solid #383838;
            padding: 20px
        }

        .issue-stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            min-height: 100px
        }

        .issue-stat-card>i {
            font-size: 28px;
            color: #e34242
        }

        .issue-stat-card strong,
        .issue-stat-card span {
            display: block
        }

        .issue-stat-card strong {
            font-size: 25px
        }

        .issue-stat-card span,
        .issue-meta {
            font-size: 12px;
            color: #aaa
        }

        .issue-kicker {
            font-size: 10px;
            letter-spacing: 2px;
            color: #e34242;
            font-weight: 800;
            text-transform: uppercase
        }

        .issue-list-item {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 16px 0;
            border-bottom: 1px solid #383838
        }

        .issue-list-cover {
            width: 75px;
            height: 95px;
            flex-shrink: 0;
            background: #111;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .issue-list-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .issue-list-cover i {
            font-size: 28px;
            color: #777
        }

        .issue-list-content {
            flex: 1;
            min-width: 0
        }

        .issue-list-content h3 {
            font-size: 17px;
            margin: 4px 0
        }

        .issue-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px
        }

        .issue-status,
        .issue-tag {
            display: inline-block;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 700;
            background: #333;
            color: #ddd
        }

        .issue-status-published {
            background: #17452d;
            color: #a5e5bc
        }

        .issue-status-draft {
            background: #51421c;
            color: #f4d88a
        }

        .issue-status-archived {
            background: #444;
            color: #ccc
        }

        .issue-list-actions {
            display: flex;
            gap: 6px;
            align-items: center
        }

        .issue-delete-btn {
            color: #e35b5b
        }

        @media(max-width:650px) {
            .issue-list-item {
                align-items: flex-start;
                flex-wrap: wrap
            }

            .issue-list-actions {
                width: 100%;
                justify-content: flex-end
            }
        }
    </style>
</x-app-layout>
