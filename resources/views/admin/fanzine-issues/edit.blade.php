<x-app-layout>
    <x-slot name="header">
        <div class="issue-kicker">INDOCILE / MODIFICATION</div>
        <h1 class="h3 mb-0">Modifier le numéro</h1>
        <p class="text-secondary mb-0">
            {{ $issue->fanzine?->name }} — Volume {{ $issue->volume_number }}, numéro {{ $issue->issue_number }}
        </p>
    </x-slot>

    <div class="container-fluid py-4">
        <form method="POST" action="{{ route('admin.fanzine-issues.update', ['issue' => $issue->id]) }}"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.fanzine-issues.partials.form')
        </form>
    </div>
</x-app-layout>
