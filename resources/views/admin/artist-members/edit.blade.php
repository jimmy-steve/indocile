<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="artist-kicker">INDOCILE / QUARTIER GÉNÉRAL</div>
                <h1 class="h3 mb-0">Modifier une association</h1>
                <small class="text-muted">
                    {{ $membership->member->name }} / {{ $artist->name }}
                </small>
            </div>

            <a href="{{ route('admin.artists.members.index', $artist) }}" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left me-1"></i> Retour aux membres
            </a>
        </div>
    </x-slot>

    <main class="container-fluid px-4 px-lg-5 py-4 ind-artists">

        <div class="artist-panel p-4">

            <div class="artist-kicker mb-2">MODIFICATION</div>
            <h2 class="h4 mb-4">Informations du membre</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Certains renseignements sont invalides.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.artists.members.update', [$artist, $membership]) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-md-6">
                        <label for="member_id" class="form-label fw-bold">
                            Artiste
                        </label>

                        <select name="member_id" id="member_id"
                            class="form-select @error('member_id') is-invalid @enderror" required>
                            @foreach ($artists as $member)
                                <option value="{{ $member->id }}" @selected(old('member_id', $membership->member_id) == $member->id)>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label fw-bold">
                            Rôle dans le groupe
                        </label>

                        <input type="text" name="role" id="role"
                            class="form-control @error('role') is-invalid @enderror"
                            value="{{ old('role', $membership->role) }}" required>

                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="instrument" class="form-label fw-bold">
                            Instrument / fonction
                        </label>

                        <input type="text" name="instrument" id="instrument" class="form-control"
                            value="{{ old('instrument', $membership->instrument) }}">
                    </div>

                    <div class="col-md-3">
                        <label for="joined_at" class="form-label fw-bold">
                            Date d'arrivée
                        </label>

                        <input type="date" name="joined_at" id="joined_at" class="form-control"
                            value="{{ old('joined_at', $membership->joined_at?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-3">
                        <label for="left_at" class="form-label fw-bold">
                            Date de départ
                        </label>

                        <input type="date" name="left_at" id="left_at" class="form-control"
                            value="{{ old('left_at', $membership->left_at?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="sort_order" class="form-label fw-bold">
                            Ordre d'affichage
                        </label>

                        <input type="number" name="sort_order" id="sort_order" class="form-control" min="0"
                            value="{{ old('sort_order', $membership->sort_order) }}">
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input type="checkbox" name="is_current" id="is_current" value="1"
                                class="form-check-input" @checked(old('is_current', $membership->is_current))>

                            <label for="is_current" class="form-check-label fw-bold">
                                Membre actuel du groupe
                            </label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold">
                            Notes / historique
                        </label>

                        <textarea name="notes" id="notes" rows="4" class="form-control">{{ old('notes', $membership->notes) }}</textarea>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.artists.members.index', $artist) }}" class="btn btn-outline-dark">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-save me-1"></i>
                        Enregistrer les modifications
                    </button>
                </div>

            </form>
        </div>

    </main>
</x-app-layout>
