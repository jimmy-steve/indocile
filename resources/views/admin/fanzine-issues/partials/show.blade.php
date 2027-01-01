<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="issue-kicker">INDOCILE / ARCHIVES</div>
                <h1 class="h3 mb-0">
                    {{ $issue->title ?: 'Volume ' . $issue->volume_number . ' — Numéro ' . $issue->issue_number }}</h1>
            </div>
            <a href="{{ route('admin.fanzine-issues.edit', $issue) }}" class="ind-btn ind-btn-primary">
                <i class="bi bi-pencil"></i> Modifier
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-4">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="issue-detail-cover">
                    @if ($issue->cover_image)
                        <img src="{{ asset('storage/' . $issue->cover_image) }}"
                            alt="{{ $issue->cover_image_alt ?: $issue->title }}">
                    @else
                        <i class="bi bi-journal-richtext"></i>
                    @endif
                </div>
            </div>

            <div class="col-lg-8">
                <div class="issue-detail-panel">
                    <div class="issue-kicker">PUBLICATION</div>
                    <h2 class="h4">{{ $issue->fanzine?->name }}</h2>

                    <div class="d-flex flex-wrap gap-2 my-3">
                        <span class="issue-detail-tag">Volume {{ $issue->volume_number }}</span>
                        <span class="issue-detail-tag">Numéro {{ $issue->issue_number }}</span>
                        <span class="issue-detail-tag">
                            {{ \App\Models\FanzineIssue::statuses()[$issue->status] ?? $issue->status }}
                        </span>
                        <span class="issue-detail-tag">{{ $issue->is_free ? 'Gratuit' : 'Payant' }}</span>
                    </div>

                    @if ($issue->description)
                        <p class="mt-4">{{ $issue->description }}</p>
                    @endif

                    <hr class="border-secondary">

                    <div class="row g-3">
                        <div class="col-sm-4">
                            <small class="text-secondary d-block">Publication</small>
                            <strong>{{ $issue->published_at?->format('d/m/Y') ?: 'Non définie' }}</strong>
                        </div>
                        <div class="col-sm-4">
                            <small class="text-secondary d-block">Nombre de pages</small>
                            <strong>{{ $issue->page_count ?: 'Non défini' }}</strong>
                        </div>
                        <div class="col-sm-4">
                            <small class="text-secondary d-block">Consultations</small>
                            <strong>{{ number_format($issue->views_count, 0, ',', ' ') }}</strong>
                        </div>
                    </div>

                    <hr class="border-secondary">

                    <h3 class="h6">Édition numérique</h3>

                    @if ($issue->pdf_file)
                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($issue->pdf_file) }}"
                            target="_blank" rel="noopener" class="ind-btn ind-btn-primary">
                            <i class="bi bi-file-earmark-pdf"></i> Consulter le PDF
                        </a>
                    @else
                        <p class="text-secondary">Aucun PDF associé.</p>
                    @endif
                </div>

                <div class="issue-detail-panel mt-4">
                    <div class="issue-kicker">CRÉATION COLLECTIVE</div>
                    <h3 class="h5 mb-3">Collaborateurs</h3>

                    @forelse($issue->contributors as $contributor)
                        <div class="issue-contributor-line">
                            <strong>{{ $contributor->name }}</strong>
                            <span>{{ $contributor->contributor_type ?: 'Collaborateur' }}</span>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Aucun collaborateur associé à ce numéro.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.fanzine-issues.index') }}" class="ind-btn">
                <i class="bi bi-arrow-left"></i> Retour aux numéros
            </a>
        </div>
    </div>

    <style>
        .issue-detail-cover {
            background: #171717;
            border: 1px solid #444;
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .issue-detail-cover img {
            width: 100%;
            max-height: 650px;
            object-fit: contain
        }

        .issue-detail-cover i {
            font-size: 5rem;
            color: #777
        }

        .issue-detail-panel {
            padding: 25px;
            background: #1b1b1b;
            border: 1px solid #383838
        }

        .issue-detail-tag {
            padding: 6px 10px;
            background: #333;
            font-size: 12px
        }

        .issue-contributor-line {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #383838
        }

        .issue-contributor-line span {
            color: #aaa;
            font-size: 13px
        }

        .issue-kicker {
            font-size: 10px;
            letter-spacing: 2px;
            color: #e34242;
            font-weight: 800;
            text-transform: uppercase
        }
    </style>
</x-app-layout>
