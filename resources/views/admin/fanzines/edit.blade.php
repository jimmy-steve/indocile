<x-app-layout>
    <x-slot name="header">
        <div class="fw-bold text-uppercase">
            <i class="bi bi-pencil-square text-danger me-2"></i>
            Administration / Modifier un fanzine
        </div>
    </x-slot>

    @include('admin.fanzines._styles')

    <div class="container py-4 ind-fanzines-admin">

        <div class="ind-admin-heading">
            <div>
                <div class="ind-kicker">Modification de publication</div>
                <h1 class="ind-page-title">Modifier.</h1>
                <p class="ind-admin-description">
                    {{ $fanzine->name }}
                </p>
            </div>

            <a href="{{ route('admin.fanzines.show', $fanzine) }}" class="ind-btn">
                <i class="bi bi-eye"></i>
                Voir la fiche
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Quelques détails doivent être corrigés.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="ind-panel">
            <form action="{{ route('admin.fanzines.update', $fanzine) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.fanzines._form')
            </form>
        </div>
    </div>
</x-app-layout>
