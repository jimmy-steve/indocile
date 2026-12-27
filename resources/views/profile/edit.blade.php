<x-app-layout>

    <x-slot name="header">
        <div class="ind-profile-header">
            <div>
                <span class="ind-profile-kicker">INDOCILE / COMPTE PERSONNEL</span>
                <h1>MON <span>IDENTITÉ.</span></h1>
                <p>Votre espace. Vos informations. Vos règles.</p>
            </div>

            <div class="ind-profile-header-mark">
                <span>NO</span>
                <small>01 — PROFIL</small>
            </div>
        </div>
    </x-slot>

    <div class="ind-profile-page">

        <div class="container-fluid px-3 px-lg-5">

            {{-- INTRODUCTION --}}
            <div class="ind-profile-intro">
                <div>
                    <span class="ind-profile-eyebrow">DOSSIER PERSONNEL / {{ now()->format('Y') }}</span>
                    <h2>Bienvenue dans <span>votre espace.</span></h2>
                    <p>
                        Gérez vos informations personnelles et la sécurité de votre compte.
                        Gardez le contrôle de votre identité numérique.
                    </p>
                </div>

                <div class="ind-profile-user-stamp">
                    <span class="ind-profile-user-initial">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <small>MEMBRE INDOCILE</small>
                    </div>
                </div>
            </div>

            {{-- NAVIGATION DES SECTIONS --}}
            <div class="ind-profile-index">
                <a href="#identite"><span>01</span> IDENTITÉ</a>
                <a href="#securite"><span>02</span> SÉCURITÉ</a>
                <a href="#desactivation"><span>03</span> ZONE ROUGE</a>
            </div>

            {{-- MESSAGES --}}
            @if (session('status') === 'profile-updated')
                <div class="ind-profile-alert ind-profile-alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    Votre identité a été mise à jour.
                </div>
            @endif

            @if (session('status') === 'password-updated')
                <div class="ind-profile-alert ind-profile-alert-success">
                    <i class="bi bi-shield-check"></i>
                    Votre mot de passe a été modifié.
                </div>
            @endif

            @if (session('status') === 'verification-link-sent')
                <div class="ind-profile-alert ind-profile-alert-success">
                    <i class="bi bi-envelope-check"></i>
                    Un nouveau lien de vérification vient de vous être envoyé.
                </div>
            @endif

            <div class="ind-profile-layout">

                {{-- CONTENU PRINCIPAL --}}
                <main class="ind-profile-main">

                    {{-- IDENTITÉ --}}
                    <section class="ind-profile-card" id="identite">

                        <div class="ind-profile-section-heading">
                            <div class="ind-profile-section-number">01</div>
                            <div>
                                <span>VOTRE DOSSIER</span>
                                <h3>IDENTITÉ <em>&</em> INFORMATIONS</h3>
                            </div>
                            <span class="ind-profile-section-tag">PERSONNEL</span>
                        </div>

                        <p class="ind-profile-description">
                            Ces informations permettent de vous identifier au sein de la communauté INDOCILE.
                        </p>

                        <form method="POST" action="{{ route('profile.update') }}" class="ind-profile-form">
                            @csrf
                            @method('PATCH')

                            <div class="row g-4">

                                <div class="col-12">
                                    <label for="name" class="ind-profile-label">
                                        NOM D'AFFICHAGE <span>*</span>
                                    </label>

                                    <input id="name" name="name" type="text"
                                        class="form-control ind-profile-input @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="email" class="ind-profile-label">
                                        ADRESSE COURRIEL <span>*</span>
                                    </label>

                                    <input id="email" name="email" type="email"
                                        class="form-control ind-profile-input @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required autocomplete="username">

                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                        <div class="ind-profile-verification">
                                            <div>
                                                <i class="bi bi-exclamation-triangle"></i>
                                                <div>
                                                    <strong>COURRIEL NON VÉRIFIÉ</strong>
                                                    <small>Confirmez votre adresse pour sécuriser votre compte.</small>
                                                </div>
                                            </div>

                                            <form method="POST" action="{{ route('verification.send') }}">
                                                @csrf
                                                <button type="submit" class="ind-profile-text-button">
                                                    RENVOYER LE LIEN <i class="bi bi-arrow-up-right"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="ind-profile-verified">
                                            <i class="bi bi-patch-check-fill"></i>
                                            ADRESSE COURRIEL VÉRIFIÉE
                                        </div>
                                    @endif
                                </div>

                            </div>

                            <div class="ind-profile-form-footer">
                                <span>MODIFICATIONS ENREGISTRÉES DANS VOTRE DOSSIER</span>

                                <button type="submit" class="ind-profile-button">
                                    ENREGISTRER <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </section>

                    {{-- SÉCURITÉ --}}
                    <section class="ind-profile-card" id="securite">

                        <div class="ind-profile-section-heading">
                            <div class="ind-profile-section-number">02</div>
                            <div>
                                <span>PROTECTION DU COMPTE</span>
                                <h3>SÉCURITÉ <em>&</em> ACCÈS</h3>
                            </div>
                            <span class="ind-profile-section-tag">CONFIDENTIEL</span>
                        </div>

                        <p class="ind-profile-description">
                            Un mot de passe solide est la première ligne de défense de votre espace personnel.
                        </p>

                        <form method="POST" action="{{ route('password.update') }}" class="ind-profile-form">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">

                                <div class="col-12">
                                    <label for="current_password" class="ind-profile-label">
                                        MOT DE PASSE ACTUEL
                                    </label>

                                    <input id="current_password" name="current_password" type="password"
                                        class="form-control ind-profile-input @error('current_password', 'updatePassword') is-invalid @enderror"
                                        autocomplete="current-password">

                                    @error('current_password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="ind-profile-label">
                                        NOUVEAU MOT DE PASSE
                                    </label>

                                    <input id="password" name="password" type="password"
                                        class="form-control ind-profile-input @error('password', 'updatePassword') is-invalid @enderror"
                                        autocomplete="new-password">

                                    @error('password', 'updatePassword')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="ind-profile-label">
                                        CONFIRMER LE MOT DE PASSE
                                    </label>

                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="form-control ind-profile-input" autocomplete="new-password">
                                </div>

                            </div>

                            <div class="ind-profile-security-note">
                                <i class="bi bi-lock-fill"></i>
                                Choisissez un mot de passe long, unique et difficile à deviner.
                            </div>

                            <div class="ind-profile-form-footer">
                                <span>VOTRE SÉCURITÉ EST ENTRE VOS MAINS</span>

                                <button type="submit" class="ind-profile-button">
                                    MODIFIER LE MOT DE PASSE <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </section>

                    {{-- ZONE ROUGE --}}
                    <section class="ind-profile-danger-card" id="desactivation">

                        <div class="ind-profile-section-heading">
                            <div class="ind-profile-danger-number">03</div>
                            <div>
                                <span>DERNIÈRE POSSIBILITÉ</span>
                                <h3>ZONE <em>ROUGE.</em></h3>
                            </div>
                            <span class="ind-profile-danger-tag">IRRÉVERSIBLE</span>
                        </div>

                        <div class="ind-profile-danger-content">
                            <div>
                                <h4>QUITTER LE MOUVEMENT ?</h4>
                                <p>
                                    La suppression de votre compte est définitive.
                                    Votre compte et les données associées seront supprimés.
                                    Cette action ne peut pas être annulée.
                                </p>
                            </div>

                            <button type="button" class="ind-profile-danger-button" data-bs-toggle="modal"
                                data-bs-target="#deleteAccountModal">
                                SUPPRIMER MON COMPTE <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </section>

                </main>

                {{-- COLONNE LATÉRALE --}}
                <aside class="ind-profile-sidebar">

                    <div class="ind-profile-side-card ind-profile-paper-card">
                        <span class="ind-profile-side-eyebrow">CARTE DE MEMBRE / NO. 001</span>

                        <div class="ind-profile-member-logo">INDOCILE<span>.</span></div>

                        <div class="ind-profile-member-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <h3>{{ $user->name }}</h3>
                        <p>{{ $user->email }}</p>

                        <div class="ind-profile-member-rule"></div>

                        <div class="ind-profile-member-data">
                            <span>STATUT</span>
                            <strong>MEMBRE</strong>
                        </div>

                        <div class="ind-profile-member-data">
                            <span>INSCRIPTION</span>
                            <strong>{{ $user->created_at?->format('d.m.Y') ?? '—' }}</strong>
                        </div>

                        <div class="ind-profile-member-stamp">INDÉPENDANT</div>
                    </div>

                    <div class="ind-profile-side-card ind-profile-manifesto">
                        <span class="ind-profile-side-eyebrow">RAPPEL / MANIFESTE</span>
                        <h3>LE WEB<br>EST À <span>NOUS.</span></h3>
                        <p>
                            Pas de permission à demander. Pas de moule à suivre.
                            Une communauté, des idées et la liberté de créer.
                        </p>
                        <div class="ind-profile-manifesto-footer">
                            INDOCILE — LE WEB HORS DES RANGS.
                        </div>
                    </div>

                    <a href="{{ url('/') }}" class="ind-profile-back-link">
                        <i class="bi bi-arrow-left"></i>
                        RETOUR AU SITE
                    </a>

                </aside>

            </div>

            <div class="ind-profile-bottom-note">
                <span>INDOCILE / ESPACE PERSONNEL</span>
                <span>RESTEZ LIBRES. RESTEZ INDOCILES.</span>
            </div>

        </div>
    </div>

    {{-- MODALE DE SUPPRESSION --}}
    <div class="modal fade ind-profile-modal" id="deleteAccountModal" tabindex="-1"
        aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <div class="modal-header">
                        <span class="ind-profile-modal-kicker">INDOCILE / ZONE ROUGE</span>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body">
                        <div class="ind-profile-modal-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                        <h2 id="deleteAccountModalLabel">VOUS ÊTES<br><span>SUR LE POINT DE PARTIR.</span></h2>

                        <p>
                            Cette action supprimera définitivement votre compte.
                            Pour confirmer, entrez votre mot de passe actuel.
                        </p>

                        <label for="delete_password" class="ind-profile-label">
                            MOT DE PASSE ACTUEL
                        </label>

                        <input id="delete_password" name="password" type="password"
                            class="form-control ind-profile-input @error('password', 'userDeletion') is-invalid @enderror"
                            autocomplete="current-password" required>

                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="ind-profile-modal-cancel" data-bs-dismiss="modal">
                            ANNULER
                        </button>

                        <button type="submit" class="ind-profile-modal-confirm">
                            CONFIRMER LA SUPPRESSION <i class="bi bi-trash3"></i>
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('deleteAccountModal');

                if (modalElement && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

</x-app-layout>
