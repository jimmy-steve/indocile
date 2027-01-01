<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold text-uppercase">
                <i class="bi bi-person-plus text-danger me-2"></i>
                Administration / Fanzines / Collaborateurs
            </span>
        </div>
    </x-slot>

    @include('admin.fanzine-contributors._styles')

    <div class="container-fluid py-4 fz-contributors">

        <div class="fz-heading">
            <div>
                <div class="fz-kicker">Archives indépendantes / Collaborateurs</div>
                <h1 class="fz-title">Nouvelle signature.</h1>
                <p class="fz-description">
                    Ajoute une personne qui contribue à la culture indépendante.
                </p>
            </div>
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

        <form action="{{ route('admin.fanzine-contributors.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.fanzine-contributors._form')
        </form>

    </div>
</x-app-layout>
