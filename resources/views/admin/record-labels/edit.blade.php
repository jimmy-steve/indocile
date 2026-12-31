<x-app-layout>

    <x-slot name="header">
        <div>
            <div class="text-danger small fw-bold">INDOCILE / CULTURE ET CRÉATION</div>
            <h1 class="h2 fw-bold mb-0">MODIFIER UN LABEL<span class="text-danger">.</span></h1>
            <p class="text-muted mb-0">{{ $label->name }}</p>
        </div>
    </x-slot>

    <div class="container-fluid px-4 px-lg-5 py-4">

        <form method="POST" action="{{ route('admin.record-labels.update', $label) }}" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.record-labels.partials.form')

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-danger fw-bold">
                    <i class="bi bi-check-lg me-1"></i> ENREGISTRER
                </button>

                <a href="{{ route('admin.record-labels.index') }}" class="btn btn-outline-dark">ANNULER</a>
            </div>
        </form>

    </div>

</x-app-layout>
