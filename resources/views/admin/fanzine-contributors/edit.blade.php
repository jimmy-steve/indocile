<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-uppercase">
                <i class="bi bi-pencil-square text-danger me-2"></i>
                Administration / Fanzines / Collaborateurs
            </span>
        </div>
    </x-slot>

    @include('admin.fanzine-contributors._styles')

    <div class="container-fluid py-4 fz-contributors">

        <div class="fz-heading">
            <div>
                <div class="fz-kicker">Archives indépendantes / Modification</div>
                <h1 class="fz-title">Modifier le profil.</h1>
                <p class="fz-description">
                    {{ $contributor->name }}
                </p>
            </div>

            <a href="{{ route('admin.fanzine-contributors.show', $contributor) }}" class="fz-btn">
                <i class="bi bi-eye"></i>
                Voir le profil
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Certains renseignements doivent être corrigés.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.fanzine-contributors.update', $contributor) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.fanzine-contributors._form')
        </form>

    </div>
</x-app-layout>
