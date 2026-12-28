<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="text-danger small fw-bold">INDOCILE / MODÉRATION</div>
                <h1 class="h2 fw-bold mb-0">SIGNALEMENTS<span class="text-danger">.</span></h1>
                <p class="text-muted mb-0">Examiner les alertes et intervenir quand c'est nécessaire.</p>
            </div>

            <a href="{{ route('admin.community.index') }}" class="btn btn-dark">
                <i class="bi bi-arrow-left me-1"></i> Publications
            </a>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4 ind-reports-admin">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-3 mb-4">
            @foreach ([['Signalements', $statistics['total'], 'bi-flag'], ['À examiner', $statistics['pending'], 'bi-hourglass-split'], ['Résolus', $statistics['resolved'], 'bi-check-circle'], ['Classés sans suite', $statistics['dismissed'], 'bi-archive']] as $stat)
                <div class="col-6 col-xl-3">
                    <div class="ind-report-stat">
                        <span>{{ $stat[0] }}</span>
                        <i class="bi {{ $stat[2] }}"></i>
                        <strong>{{ $stat[1] }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="ind-report-panel">

            <div class="mb-4">
                <div class="ind-report-kicker">CENTRE DE MODÉRATION</div>
                <h2 class="h4 fw-bold mb-0">FILE DES SIGNALEMENTS</h2>
            </div>

            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2 mb-4">

                <div class="col-md-5">
                    <select name="status" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="pending" @selected(request('status') === 'pending')>À examiner</option>
                        <option value="reviewed" @selected(request('status') === 'reviewed')>Examinés</option>
                        <option value="resolved" @selected(request('status') === 'resolved')>Résolus</option>
                        <option value="dismissed" @selected(request('status') === 'dismissed')>Classés sans suite</option>
                    </select>
                </div>

                <div class="col-md-5">
                    <select name="reason" class="form-select">
                        <option value="">Toutes les raisons</option>
                        <option value="spam" @selected(request('reason') === 'spam')>Pourriel</option>
                        <option value="harassment" @selected(request('reason') === 'harassment')>Harcèlement</option>
                        <option value="inappropriate" @selected(request('reason') === 'inappropriate')>Contenu inapproprié</option>
                        <option value="misinformation" @selected(request('reason') === 'misinformation')>Désinformation</option>
                        <option value="other" @selected(request('reason') === 'other')>Autre</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-danger flex-grow-1">
                        <i class="bi bi-funnel"></i>
                    </button>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-dark">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table align-middle ind-report-table">
                    <thead>
                        <tr>
                            <th>CONTENU SIGNALÉ</th>
                            <th>PAR</th>
                            <th>RAISON</th>
                            <th>DATE</th>
                            <th>STATUT</th>
                            <th>TRAITEMENT</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reports as $report)
                            @php
                                $reasonLabels = [
                                    'spam' => 'Pourriel',
                                    'harassment' => 'Harcèlement',
                                    'inappropriate' => 'Contenu inapproprié',
                                    'misinformation' => 'Désinformation',
                                    'other' => 'Autre',
                                ];

                                $statusLabels = [
                                    'pending' => 'À examiner',
                                    'reviewed' => 'Examiné',
                                    'resolved' => 'Résolu',
                                    'dismissed' => 'Classé sans suite',
                                ];

                                $reportedContent = $report->post
                                    ? ($report->post->title ?:
                                    $report->post->body)
                                    : $report->comment?->body ?? 'Contenu indisponible';
                            @endphp

                            <tr>
                                <td style="min-width: 220px;">
                                    <strong>{{ $report->post ? 'Publication' : 'Commentaire' }}</strong>
                                    <div class="small text-muted mt-1">
                                        {{ \Illuminate\Support\Str::limit($reportedContent, 110) }}
                                    </div>

                                    @if ($report->details)
                                        <div class="small mt-2">
                                            <strong>Détails :</strong>
                                            {{ \Illuminate\Support\Str::limit($report->details, 140) }}
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $report->user?->name ?? 'Compte supprimé' }}</td>

                                <td>
                                    {{ $reasonLabels[$report->reason] ?? $report->reason }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $report->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    @if ($report->status === 'pending')
                                        <span class="badge bg-danger">À EXAMINER</span>
                                    @elseif ($report->status === 'resolved')
                                        <span class="badge bg-success">RÉSOLU</span>
                                    @elseif ($report->status === 'dismissed')
                                        <span class="badge bg-secondary">CLASSÉ</span>
                                    @else
                                        <span class="badge bg-warning text-dark">EXAMINÉ</span>
                                    @endif
                                </td>

                                <td style="min-width: 190px;">
                                    <form method="POST" action="{{ route('admin.reports.update', $report) }}"
                                        class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status" class="form-select form-select-sm">
                                            @foreach ($statusLabels as $value => $label)
                                                <option value="{{ $value }}" @selected($report->status === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button class="btn btn-sm btn-dark" title="Enregistrer">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>

                                    @if ($report->reviewer)
                                        <div class="small text-muted mt-2">
                                            Traité par {{ $report->reviewer->name }}
                                        </div>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-check display-5 d-block mb-2"></i>
                                    Aucun signalement dans cette sélection.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $reports->links() }}
            </div>

        </section>

    </div>

    <style>
        .ind-reports-admin {
            --ind-red: #D92727;
            --ind-black: #111;
            --ind-paper: #E8E3D5;
        }

        .ind-report-stat {
            position: relative;
            padding: 20px;
            min-height: 125px;
            background: var(--ind-black);
            color: var(--ind-paper);
            border-bottom: 3px solid var(--ind-red);
        }

        .ind-report-stat span {
            display: block;
            color: #aaa;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .ind-report-stat i {
            position: absolute;
            top: 17px;
            right: 18px;
            color: var(--ind-red);
            font-size: 1.3rem;
        }

        .ind-report-stat strong {
            display: block;
            margin-top: 15px;
            font-size: 2rem;
        }

        .ind-report-panel {
            padding: 25px;
            background: white;
            border: 1px solid #dedbd3;
        }

        .ind-report-kicker {
            color: var(--ind-red);
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .12em;
            margin-bottom: 6px;
        }

        .ind-report-table thead th {
            padding: 13px;
            color: white;
            background: var(--ind-black);
            font-size: .68rem;
            letter-spacing: .07em;
            white-space: nowrap;
        }

        .ind-report-table tbody td {
            padding: 15px 13px;
        }

        @media (max-width: 767px) {
            .ind-report-panel {
                padding: 15px;
            }
        }
    </style>

</x-app-layout>
