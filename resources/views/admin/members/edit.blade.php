<x-app-layout>

    <x-slot name="header">
        <div class="container-fluid ind-member-admin-header">
            <div>
                <span class="ind-punk-kicker">INDOCILE / MODIFICATION / DOSSIER #{{ $member->id }}</span>
                <h1>MODIFIER <span>UN MEMBRE</span></h1>
            </div>

            <a href="{{ route('admin.members.show', $member) }}" class="ind-punk-back">
                <i class="bi bi-arrow-left"></i> RETOUR À LA FICHE
            </a>
        </div>
    </x-slot>

    @php
        $profile = $member->memberProfile;

        $socialLinks = $profile?->social_links ?? [];
    @endphp

    <div class="container-fluid ind-punk-member-edit py-4">

        <div class="ind-punk-edit-intro">
            <div>
                <span class="ind-punk-kicker">INTERVENTION ADMINISTRATIVE / ÉDITION</span>
                <h2>ON PASSE AUX <span>MODIFICATIONS.</span></h2>
                <p>
                    Modifie les informations du membre et contrôle les paramètres
                    de son espace INDOCILE.
                </p>
            </div>

            <div class="ind-punk-edit-number">
                #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        @if ($errors->any())
            <div class="ind-punk-error">
                <strong><i class="bi bi-exclamation-triangle"></i> ERREUR DE VALIDATION</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.members.update', $member) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">

                <div class="col-xl-8">

                    {{-- IDENTITÉ --}}
                    <section class="ind-punk-edit-panel mb-4">

                        <div class="ind-punk-edit-heading">
                            <span>01 / IDENTITÉ DU MEMBRE</span>
                            <i class="bi bi-person-vcard"></i>
                        </div>

                        <div class="ind-punk-edit-body">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="ind-punk-label" for="name">NOM COMPLET DU COMPTE</label>
                                    <input type="text" id="name" name="name"
                                        class="form-control ind-punk-input" value="{{ old('name', $member->name) }}"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="ind-punk-label" for="email">ADRESSE COURRIEL</label>
                                    <input type="email" id="email" name="email"
                                        class="form-control ind-punk-input" value="{{ old('email', $member->email) }}"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="ind-punk-label" for="display_name">NOM D'AFFICHAGE</label>
                                    <input type="text" id="display_name" name="display_name"
                                        class="form-control ind-punk-input"
                                        value="{{ old('display_name', $profile?->display_name) }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="ind-punk-label" for="username">NOM D'UTILISATEUR</label>
                                    <div class="input-group">
                                        <span class="input-group-text ind-punk-input-addon">@</span>
                                        <input type="text" id="username" name="username"
                                            class="form-control ind-punk-input"
                                            value="{{ old('username', $profile?->username) }}" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="ind-punk-label" for="biography">BIOGRAPHIE</label>
                                    <textarea id="biography" name="biography" rows="5" class="form-control ind-punk-input"
                                        placeholder="Quelques mots sur ce membre...">{{ old('biography', $profile?->biography) }}</textarea>
                                </div>

                                <div class="col-12">
                                    <label class="ind-punk-label" for="website">SITE WEB</label>
                                    <input type="url" id="website" name="website"
                                        class="form-control ind-punk-input"
                                        value="{{ old('website', $profile?->website) }}" placeholder="https://...">
                                </div>

                            </div>

                        </div>

                    </section>

                    {{-- RÉSEAUX SOCIAUX --}}
                    <section class="ind-punk-edit-panel mb-4">

                        <div class="ind-punk-edit-heading">
                            <span>02 / RÉSEAUX ET PRÉSENCE EN LIGNE</span>
                            <i class="bi bi-share"></i>
                        </div>

                        <div class="ind-punk-edit-body">

                            <p class="ind-punk-help">
                                Entre les liens sous forme d'objet JSON. Les plateformes
                                sont facultatives.
                            </p>

                            <label class="ind-punk-label" for="social_links">LIENS SOCIAUX — JSON</label>

                            <textarea name="social_links" id="social_links" rows="7" class="form-control ind-punk-input ind-punk-code-input">{{ old('social_links', json_encode($socialLinks, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) }}</textarea>

                            <small class="ind-punk-help">
                                Exemple :
                                {"instagram":"https://instagram.com/nom","bandcamp":"https://nom.bandcamp.com"}
                            </small>

                        </div>

                    </section>

                    {{-- PARAMÈTRES DU PROFIL --}}
                    <section class="ind-punk-edit-panel mb-4">

                        <div class="ind-punk-edit-heading">
                            <span>03 / PARAMÈTRES DU PROFIL</span>
                            <i class="bi bi-sliders"></i>
                        </div>

                        <div class="ind-punk-edit-body">

                            <label class="ind-punk-switch-row">
                                <span>
                                    <strong>Profil public</strong>
                                    <small>Permettre aux visiteurs de consulter ce profil.</small>
                                </span>

                                <input type="hidden" name="is_public" value="0">
                                <input type="checkbox" name="is_public" value="1" class="form-check-input"
                                    @checked(old('is_public', $profile?->is_public ?? true))>
                            </label>

                        </div>

                    </section>

                    {{-- NOTE ADMIN --}}
                    <section class="ind-punk-edit-panel mb-4">

                        <div class="ind-punk-edit-heading">
                            <span>04 / NOTES INTERNES</span>
                            <i class="bi bi-journal-text"></i>
                        </div>

                        <div class="ind-punk-edit-body">

                            <label class="ind-punk-label" for="approval_note">NOTE ADMINISTRATIVE</label>

                            <textarea id="approval_note" name="approval_note" rows="4" class="form-control ind-punk-input"
                                placeholder="Note interne concernant ce membre...">{{ old('approval_note', $member->approval_note) }}</textarea>

                            <p class="ind-punk-help mt-2">
                                Cette note est réservée à l'administration.
                            </p>

                        </div>

                    </section>

                </div>

                {{-- PANNEAU LATÉRAL --}}
                <div class="col-xl-4">

                    <section class="ind-punk-edit-sidebar mb-4">

                        <span class="ind-punk-kicker">CONTRÔLE DU COMPTE</span>
                        <h3>PARAMÈTRES ADMIN</h3>

                        <div class="mb-4">
                            <label class="ind-punk-label" for="approval_status">APPROBATION</label>

                            <select name="approval_status" id="approval_status" class="form-select ind-punk-input"
                                required>
                                <option value="pending" @selected(old('approval_status', $member->approval_status) === 'pending')>
                                    En attente
                                </option>
                                <option value="approved" @selected(old('approval_status', $member->approval_status) === 'approved')>
                                    Approuvé
                                </option>
                                <option value="rejected" @selected(old('approval_status', $member->approval_status) === 'rejected')>
                                    Refusé
                                </option>
                            </select>
                        </div>

                        <div class="ind-punk-switch-admin">
                            <label class="ind-punk-label">ACTIVATION DU COMPTE</label>

                            <input type="hidden" name="is_active" value="0">

                            <label class="ind-punk-switch-row">
                                <span>
                                    <strong>Compte actif</strong>
                                    <small>Autoriser le membre à accéder à son compte.</small>
                                </span>

                                <input type="checkbox" name="is_active" value="1" class="form-check-input"
                                    @checked(old('is_active', $member->is_active))>
                            </label>
                        </div>

                        <div class="ind-punk-admin-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>À MANIPULER AVEC ATTENTION</strong>
                            <p>
                                Modifier le statut d'approbation ou désactiver un compte
                                peut changer l'accès du membre à la plateforme.
                            </p>
                        </div>

                    </section>

                    <div class="ind-punk-save-panel">
                        <span class="ind-punk-kicker">TERMINER L'INTERVENTION</span>

                        <button type="submit" class="ind-punk-button ind-punk-button-red w-100">
                            <i class="bi bi-save"></i> ENREGISTRER LES MODIFICATIONS
                        </button>

                        <a href="{{ route('admin.members.show', $member) }}" class="ind-punk-cancel">
                            ANNULER ET RETOURNER
                        </a>
                    </div>

                </div>

            </div>

        </form>

    </div>

</x-app-layout>
