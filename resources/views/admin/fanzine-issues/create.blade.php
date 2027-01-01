<x-app-layout>
    <x-slot name="header">
        <div class="issue-kicker">INDOCILE / NOUVELLE PUBLICATION</div>
        <h1 class="h3 mb-0">Créer un numéro</h1>
    </x-slot>

    <div class="container-fluid py-4">
        <form method="POST" action="{{ route('admin.fanzine-issues.store') }}" enctype="multipart/form-data">
            @csrf

            @include('admin.fanzine-issues.partials.form')
        </form>
    </div>
</x-app-layout>
