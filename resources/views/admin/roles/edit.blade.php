<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / GESTION DES ACCÈS
            </div>
            <span>MODIFICATION D'UN RÔLE</span>
        </div>
    </x-slot>

    <main class="cm-page py-5">

        <div class="container-fluid px-lg-5">

            {{-- INTRODUCTION --}}
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <div class="cm-kicker mb-2">QUARTIER GÉNÉRAL / RÔLES</div>
                    <h1 class="cm-title mb-2">MODIFIER LE RÔLE<span>.</span></h1>
                    <p class="cm-intro mb-0">
                        Modifier les informations descriptives d'un niveau d'accès.
                    </p>
                </div>

                <a href="{{ route('admin.roles.index') }}" class="btn cm-btn-back">
                    <i class="bi bi-arrow-left me-2"></i>
                    RETOUR AUX RÔLES
                </a>
            </div>

            {{-- ERREURS --}}
            @if (session('success'))
                <div class="alert cm-alert cm-alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert cm-alert cm-alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert cm-alert cm-alert-danger">
                    <strong>Certains champs doivent être corrigés.</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">

                {{-- FORMULAIRE --}}
                <div class="col-lg-8">

                    <section class="cm-panel">

                        <div class="cm-panel-heading">
                            <div>
                                <span class="cm-section-index">01 / CONFIGURATION</span>
                                <h2>INFORMATIONS DU RÔLE</h2>
                            </div>

                            <i class="bi bi-shield-lock"></i>
                        </div>

                        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                            @csrf
                            @method('PUT')

                            {{-- NOM --}}
                            <div class="mb-4">
                                <label for="name" class="cm-form-label">
                                    NOM DU RÔLE
                                </label>

                                <input type="text" id="name" name="name"
                                    class="form-control cm-input @error('name') is-invalid @enderror"
                                    value="{{ old('name', $role->name) }}" maxlength="255" required>

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- IDENTIFIANT TECHNIQUE --}}
                            <div class="mb-4">
                                <label for="slug" class="cm-form-label">
                                    IDENTIFIANT TECHNIQUE
                                </label>

                                <input type="text" id="slug" class="form-control cm-input cm-input-locked"
                                    value="{{ $role->slug }}" disabled>

                                <div class="cm-help mt-2">
                                    <i class="bi bi-lock me-1"></i>
                                    Identifiant protégé. Il est utilisé par les contrôles d'accès de l'application.
                                </div>
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="mb-4">
                                <label for="description" class="cm-form-label">
                                    DESCRIPTION
                                </label>

                                <textarea id="description" name="description"
                                    class="form-control cm-input cm-textarea @error('description') is-invalid @enderror" rows="5" maxlength="1000"
                                    placeholder="Décris les responsabilités et le niveau d'accès de ce rôle...">{{ old('description', $role->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="cm-help mt-2">
                                    Maximum 1000 caractères.
                                </div>
                            </div>

                            {{-- ACTIONS --}}
                            <div class="cm-form-actions">

                                <a href="{{ route('admin.roles.index') }}" class="btn cm-btn-cancel">
                                    ANNULER
                                </a>

                                <button type="submit" class="btn cm-btn-primary">
                                    <i class="bi bi-check2-circle me-2"></i>
                                    ENREGISTRER LES MODIFICATIONS
                                </button>

                            </div>

                        </form>

                    </section>

                </div>

                {{-- FICHE LATÉRALE --}}
                <div class="col-lg-4">

                    <aside class="cm-side-card">

                        <span class="cm-section-index">02 / FICHE DU RÔLE</span>

                        @php
                            $roleIcon = match ($role->slug) {
                                'admin' => 'bi-shield-fill-check',
                                'editor' => 'bi-pencil-square',
                                'member' => 'bi-person',
                                default => 'bi-shield',
                            };

                            $roleType = match ($role->slug) {
                                'admin' => 'ACCÈS ADMINISTRATION',
                                'editor' => 'GESTION ÉDITORIALE',
                                'member' => 'ESPACE MEMBRE',
                                default => 'RÔLE PERSONNALISÉ',
                            };
                        @endphp

                        <div class="cm-profile-icon">
                            <i class="bi {{ $roleIcon }}"></i>
                        </div>

                        <h2>{{ $role->name }}</h2>

                        <span class="cm-role-tag">
                            {{ $role->slug }}
                        </span>

                        <div class="cm-side-divider"></div>

                        <div class="cm-side-info">
                            <span>TYPE DE RÔLE</span>
                            <strong>{{ $roleType }}</strong>
                        </div>

                        <div class="cm-side-info">
                            <span>MEMBRES ASSOCIÉS</span>
                            <strong>{{ $role->users_count }}</strong>
                        </div>

                        <div class="cm-side-info">
                            <span>COMPTES ACTIFS</span>
                            <strong>{{ $role->active_users_count }}</strong>
                        </div>

                        <div class="cm-side-divider"></div>

                        <div class="cm-side-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>

                            <p class="mb-0">
                                Les changements apportés au nom et à la description
                                seront visibles dans les interfaces qui utilisent ce rôle.
                                Son identifiant technique demeure inchangé.
                            </p>
                        </div>

                    </aside>

                </div>

            </div>

            <div class="cm-footer-note mt-4">
                <span>INDOCILE / ADMINISTRATION</span>
                <span>LE WEB HORS DES RANGS.</span>
            </div>

        </div>

    </main>

    <style>
        .cm-page {
            background: #f1eee7;
            min-height: 100vh;
            color: #191919;
        }

        .cm-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            font-size: .7rem;
            letter-spacing: .12em;
            font-weight: 800;
        }

        .cm-topbar-brand {
            display: flex;
            align-items: center;
            gap: .65rem;
        }

        .cm-status-dot {
            width: 9px;
            height: 9px;
            background: #d62d25;
            display: inline-block;
            border-radius: 50%;
        }

        .cm-kicker,
        .cm-section-index,
        .cm-form-label {
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .14em;
        }

        .cm-title {
            font-size: clamp(2.3rem, 5vw, 4.7rem);
            line-height: .95;
            font-weight: 1000;
            letter-spacing: -.065em;
        }

        .cm-title span {
            color: #d62d25;
        }

        .cm-intro {
            color: #69645e;
        }

        .cm-btn-back,
        .cm-btn-cancel {
            border: 1px solid #cfc8bc;
            border-radius: 0;
            color: #211f1d;
            font-size: .68rem;
            font-weight: 900;
            letter-spacing: .06em;
            padding: .75rem 1rem;
        }

        .cm-btn-back:hover,
        .cm-btn-cancel:hover {
            background: #211f1d;
            color: white;
        }

        .cm-panel,
        .cm-side-card {
            background: #fffdf8;
            border: 1px solid #ded9cf;
            padding: clamp(1.2rem, 3vw, 2rem);
        }

        .cm-panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #211f1d;
            padding-bottom: 1rem;
            margin-bottom: 1.75rem;
        }

        .cm-panel-heading h2 {
            font-size: 1.25rem;
            font-weight: 1000;
            margin: .25rem 0 0;
        }

        .cm-panel-heading>i {
            color: #d62d25;
            font-size: 1.5rem;
        }

        .cm-form-label {
            display: block;
            margin-bottom: .55rem;
        }

        .cm-input {
            border: 1px solid #d6d0c5;
            border-radius: 0;
            min-height: 45px;
            background: #fff;
        }

        .cm-input:focus {
            border-color: #d62d25;
            box-shadow: 0 0 0 .15rem #d62d2525;
        }

        .cm-input-locked {
            background: #eeeae2;
            color: #777067;
            font-weight: 800;
            letter-spacing: .04em;
        }

        .cm-textarea {
            min-height: 130px;
            resize: vertical;
        }

        .cm-help {
            color: #827c73;
            font-size: .75rem;
        }

        .cm-form-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: .75rem;
            border-top: 1px solid #e5dfd5;
            padding-top: 1.5rem;
            margin-top: 2rem;
        }

        .cm-btn-primary {
            background: #d62d25;
            color: white;
            border: 1px solid #d62d25;
            border-radius: 0;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: .06em;
            padding: .8rem 1rem;
        }

        .cm-btn-primary:hover {
            background: #a91e19;
            color: white;
        }

        .cm-profile-icon {
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            margin: 1.5rem 0 1rem;
            background: #211f1d;
            color: white;
            font-size: 2rem;
        }

        .cm-side-card h2 {
            font-size: 1.4rem;
            font-weight: 1000;
            margin-bottom: .6rem;
        }

        .cm-role-tag {
            display: inline-block;
            background: #eee9df;
            padding: .4rem .6rem;
            font-size: .68rem;
            font-weight: 900;
        }

        .cm-side-divider {
            border-top: 1px solid #e5dfd5;
            margin: 1.25rem 0;
        }

        .cm-side-info {
            display: flex;
            flex-direction: column;
            gap: .2rem;
            margin-bottom: 1rem;
        }

        .cm-side-info span {
            color: #827c73;
            font-size: .62rem;
            font-weight: 900;
            letter-spacing: .1em;
        }

        .cm-side-info strong {
            font-size: .85rem;
        }

        .cm-side-warning {
            display: flex;
            align-items: flex-start;
            background: #f1eee7;
            padding: 1rem;
            color: #625d55;
            font-size: .75rem;
        }

        .cm-side-warning i {
            color: #d62d25;
            flex-shrink: 0;
        }

        .cm-alert {
            border-radius: 0;
        }

        .cm-alert-success {
            background: #e6f1e9;
            border-color: #b8d4bf;
        }

        .cm-alert-danger {
            background: #f8e8e6;
            border-color: #e8bfbb;
        }

        .cm-footer-note {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            color: #827c73;
            font-size: .62rem;
            font-weight: 900;
            letter-spacing: .12em;
        }

        @media (max-width: 575px) {
            .cm-footer-note {
                flex-direction: column;
            }

            .cm-form-actions>* {
                width: 100%;
            }
        }
    </style>

</x-app-layout>
