<x-app-layout>
    <x-slot name="header">
        <div class="fw-bold text-uppercase">
            <i class="bi bi-plus-circle text-danger me-2"></i>
            Administration / Nouveau fanzine
        </div>
    </x-slot>

    @include('admin.fanzines._styles')

    <div class="container py-4 ind-fanzines-admin">

        <div class="ind-admin-heading">
            <div>
                <div class="ind-kicker">Nouvelle publication</div>
                <h1 class="ind-page-title">Ajouter un fanzine.</h1>
                <p class="ind-admin-description">
                    Une nouvelle voix indépendante rejoint le répertoire.
                </p>
            </div>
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
            <form action="{{ route('admin.fanzines.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                @include('admin.fanzines._form')
            </form>
        </div>
    </div>
</x-app-layout>
