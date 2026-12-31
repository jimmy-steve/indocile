<x-app-layout>

    <x-slot name="header">
        <div class="cm-topbar">
            <div class="cm-topbar-brand">
                <span class="cm-status-dot"></span>
                INDOCILE / ADMINISTRATION
            </div>
            <span>QUARTIER GÉNÉRAL.</span>
        </div>
    </x-slot>

    <main class="ind-user-edit">

        <div class="container py-5">

            <div class="ind-user-edit-nav">
                <a href="{{ route('admin.users.show', $user) }}">
                    <i class="bi bi-arrow-left"></i>
                    RETOUR AU DOSSIER DU MEMBRE
                </a>

                <span>ADMINISTRATION / MODIFICATION</span>
            </div>

            <header class="ind-user-edit-heading">

                <div>
                    <span class="ind-user-kicker">
                        QUARTIER GÉNÉRAL / GESTION DES ACCÈS
                    </span>

                    <h1>MODIFIER UN MEMBRE<span>.</span></h1>

                    <p>
                        Mettre à jour les informations et les autorisations du compte.
                    </p>
                </div>

                <div class="ind-user-edit-number">
                    <span>COMPTE</span>
                    <strong>#{{ $user->id }}</strong>
                </div>

            </header>

            @if ($errors->any())
                <div class="ind-user-edit-flash">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    Vérifie les informations soumises avant de continuer.
                </div>
            @endif

            <div class="row g-4">

                <div class="col-lg-8">

                    <section class="ind-user-edit-panel">

                        <div class="ind-user-edit-panel-heading">
                            <span>01 / INFORMATIONS DU MEMBRE</span>
                            <i class="bi bi-person-gear"></i>
                        </div>

                        <form method="POST" action="{{ route('admin.users.update', $user) }}"
                            class="ind-user-edit-form">

                            @csrf
                            @method('PUT')

                            <div class="mb-4">

                                <label for="name" class="form-label">
                                    NOM COMPLET
                                </label>

                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required maxlength="255">

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label for="email" class="form-label">
                                    ADRESSE COURRIEL
                                </label>

                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required maxlength="255">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label for="role_id" class="form-label">
                                    RÔLE DU MEMBRE
                                </label>

                                <select name="role_id" id="role_id"
                                    class="form-select @error('role_id') is-invalid @enderror" required>

                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id) === (string) $role->id)>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('role_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="form-help">
                                    Le rôle détermine le niveau d'accès du membre.
                                </small>

                            </div>

                            {{-- STATUT --}}
                            <div class="ind-user-status-editor">

                                <div>
                                    <strong>ACCÈS À LA PLATEFORME</strong>
                                    <p>
                                        Autoriser ou suspendre l'accès de ce compte.
                                    </p>
                                </div>

                                <div class="form-check form-switch">

                                    <input type="hidden" name="is_active" value="0">

                                    <input class="form-check-input" type="checkbox" role="switch" name="is_active"
                                        id="is_active" value="1" @checked(old('is_active', $user->is_active))>

                                    <label class="form-check-label" for="is_active">
                                        Compte actif
                                    </label>

                                </div>

                            </div>

                            <div class="ind-user-edit-actions">

                                <a href="{{ route('admin.users.show', $user) }}" class="ind-user-cancel">
                                    ANNULER
                                </a>

                                <button type="submit" class="ind-user-save">
                                    <i class="bi bi-check2-circle"></i>
                                    ENREGISTRER LES MODIFICATIONS
                                </button>

                            </div>

                        </form>

                    </section>

                </div>

                <div class="col-lg-4">

                    <section class="ind-user-edit-side">

                        <div class="ind-user-edit-panel-heading">
                            <span>02 / COMPTE CONCERNÉ</span>
                            <i class="bi bi-person"></i>
                        </div>

                        <div class="ind-user-edit-member">

                            <div class="ind-user-edit-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <strong>{{ $user->name }}</strong>

                            <small>{{ $user->email }}</small>

                            <span>
                                MEMBRE #{{ $user->id }}
                            </span>

                        </div>

                    </section>

                    <div class="ind-user-edit-warning mt-4">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div>
                            <strong>ATTENTION AUX AUTORISATIONS</strong>

                            <p>
                                La modification d'un rôle peut changer les accès
                                disponibles pour ce membre.
                            </p>

                            <p>
                                Un administrateur ne doit pas pouvoir désactiver
                                son propre compte ni retirer le dernier accès administrateur.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            <footer class="ind-user-edit-footer">
                <span>INDOCILE / GESTION DES MEMBRES</span>
                <span>LE WEB HORS DES RANGS.</span>
            </footer>

        </div>

    </main>

    <style>
        .ind-user-edit {
            --ind-black: #171717;
            --ind-red: #d92727;
            --ind-paper: #e8e3d5;
            --ind-white: #f5f2e9;
            --ind-muted: #777268;
            --ind-border: #d5d0c4;

            min-height: 80vh;
            padding-bottom: 30px;
            background: var(--ind-paper);
            color: var(--ind-black);
        }

        .ind-user-edit * {
            box-sizing: border-box;
        }

        .ind-user-edit-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 35px;
            font-size: .68rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .ind-user-edit-nav a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ind-black);
            text-decoration: none;
        }

        .ind-user-edit-nav a:hover {
            color: var(--ind-red);
        }

        .ind-user-edit-nav span {
            color: var(--ind-muted);
        }

        .ind-user-edit-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 25px;
            padding-bottom: 28px;
            margin-bottom: 32px;
            border-bottom: 5px solid var(--ind-black);
        }

        .ind-user-kicker {
            color: var(--ind-red);
            font-size: .7rem;
            font-weight: 1000;
            letter-spacing: .14em;
        }

        .ind-user-edit-heading h1 {
            margin: 14px 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3rem, 7vw, 5.5rem);
            font-weight: 1000;
            line-height: .85;
            letter-spacing: -.06em;
        }

        .ind-user-edit-heading h1 span {
            color: var(--ind-red);
        }

        .ind-user-edit-heading p {
            margin: 15px 0 0;
            color: #625e56;
            font-size: .92rem;
        }

        .ind-user-edit-number {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 90px;
            padding: 12px 18px;
            background: var(--ind-black);
            color: white;
            border-bottom: 4px solid var(--ind-red);
        }

        .ind-user-edit-number span {
            color: #aaa;
            font-size: .58rem;
            font-weight: 1000;
        }

        .ind-user-edit-number strong {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
        }

        .ind-user-edit-flash {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 22px;
            border: 2px solid var(--ind-black);
            background: #efb9b9;
            font-size: .85rem;
            font-weight: 800;
        }

        .ind-user-edit-panel,
        .ind-user-edit-side {
            background: var(--ind-white);
            border: 2px solid var(--ind-black);
        }

        .ind-user-edit-panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 20px;
            background: var(--ind-black);
            color: white;
            font-size: .64rem;
            font-weight: 1000;
            letter-spacing: .09em;
        }

        .ind-user-edit-panel-heading i {
            color: var(--ind-red);
            font-size: 1.1rem;
        }

        .ind-user-edit-form {
            padding: 25px;
        }

        .ind-user-edit-form .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: .65rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .ind-user-edit-form .form-control,
        .ind-user-edit-form .form-select {
            min-height: 46px;
            padding: 10px 13px;
            border: 1px solid var(--ind-black);
            border-radius: 0;
            background-color: white;
            font-size: .85rem;
            box-shadow: none;
        }

        .ind-user-edit-form .form-control:focus,
        .ind-user-edit-form .form-select:focus {
            border-color: var(--ind-red);
            box-shadow: 0 0 0 3px rgba(217, 39, 39, .12);
        }

        .form-help {
            display: block;
            margin-top: 7px;
            color: var(--ind-muted);
            font-size: .7rem;
        }

        .ind-user-status-editor {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 17px;
            background: var(--ind-paper);
            border: 1px solid var(--ind-border);
        }

        .ind-user-status-editor strong {
            font-size: .67rem;
            font-weight: 1000;
        }

        .ind-user-status-editor p {
            margin: 5px 0 0;
            color: var(--ind-muted);
            font-size: .72rem;
        }

        .ind-user-status-editor .form-check {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
        }

        .ind-user-status-editor .form-check-input {
            width: 2.5em;
            height: 1.3em;
            margin: 0;
            border-radius: 20px;
            cursor: pointer;
        }

        .ind-user-status-editor .form-check-input:checked {
            background-color: #27643b;
            border-color: #27643b;
        }

        .ind-user-status-editor .form-check-label {
            font-size: .7rem;
            font-weight: 800;
        }

        .ind-user-edit-actions {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        .ind-user-cancel,
        .ind-user-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 45px;
            padding: 12px 17px;
            border: 2px solid var(--ind-black);
            font-size: .65rem;
            font-weight: 1000;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .ind-user-cancel {
            background: transparent;
            color: var(--ind-black);
        }

        .ind-user-cancel:hover {
            background: var(--ind-black);
            color: white;
        }

        .ind-user-save {
            background: var(--ind-black);
            color: white;
        }

        .ind-user-save:hover {
            background: var(--ind-red);
            border-color: var(--ind-red);
        }

        .ind-user-edit-member {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 25px 15px;
            text-align: center;
        }

        .ind-user-edit-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 75px;
            height: 75px;
            margin-bottom: 13px;
            background: var(--ind-black);
            color: white;
            border-bottom: 4px solid var(--ind-red);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.5rem;
            font-weight: 1000;
        }

        .ind-user-edit-member strong {
            font-size: .9rem;
            font-weight: 1000;
        }

        .ind-user-edit-member small {
            margin-top: 5px;
            color: var(--ind-muted);
            font-size: .7rem;
            overflow-wrap: anywhere;
        }

        .ind-user-edit-member>span {
            margin-top: 12px;
            color: var(--ind-red);
            font-size: .6rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        .ind-user-edit-warning {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            background: #f4e5b8;
            border: 2px solid var(--ind-black);
        }

        .ind-user-edit-warning>i {
            color: var(--ind-red);
            font-size: 1.3rem;
        }

        .ind-user-edit-warning strong {
            font-size: .67rem;
            font-weight: 1000;
        }

        .ind-user-edit-warning p {
            margin: 7px 0 0;
            font-size: .72rem;
            line-height: 1.5;
        }

        .ind-user-edit-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 35px;
            padding-top: 15px;
            border-top: 2px solid var(--ind-black);
            color: var(--ind-muted);
            font-size: .62rem;
            font-weight: 1000;
            letter-spacing: .08em;
        }

        @media (max-width: 767px) {
            .ind-user-edit-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .ind-user-edit-form {
                padding: 18px;
            }

            .ind-user-edit-actions>* {
                width: 100%;
            }
        }
    </style>

</x-app-layout>
