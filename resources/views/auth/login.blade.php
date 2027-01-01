<x-guest-layout>

    <section class="ind-auth-page mt-4">

        <div class="ind-auth-poster">
            <div class="ind-auth-poster-top">
                <span>INDOCILE / 001</span>
                <span>ESPACE MEMBRE</span>
            </div>

            <div class="ind-auth-poster-content">
                <div class="ind-auth-stamp">ACCÈS LIBRE</div>

                <div class="ind-auth-big-title">
                    RESTE<br>
                    <span>INDOCILE.</span>
                </div>

                <p class="ind-auth-poster-description">
                    Un espace pour celles et ceux qui créent,
                    découvrent, partagent et refusent de suivre
                    le mouvement.
                </p>

                <div class="ind-auth-poster-bottom">
                    <span>LA CULTURE N'APPARTIENT À PERSONNE.</span>
                    <span>NOUS SOMMES LE WEB.</span>
                </div>
            </div>

            <div class="ind-auth-poster-number">01</div>
        </div>

        <div class="ind-auth-form-panel">

            <div class="ind-auth-eyebrow">
                <span class="ind-auth-dot"></span>
                TON ESPACE / CONNEXION
            </div>

            <h1 class="ind-auth-heading">
                DE RETOUR<span>?</span>
            </h1>

            <p class="ind-auth-intro">
                Reprends ta place dans la communauté indépendante.
            </p>

            <x-auth-session-status class="ind-auth-status" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="ind-auth-form">
                @csrf

                <div class="ind-auth-field">
                    <label for="email">ADRESSE COURRIEL</label>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="ton@adresse.com" required autofocus autocomplete="username">
                    </div>

                    @if ($errors->get('email'))
                        <div class="ind-auth-error">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="ind-auth-field">
                    <div class="ind-auth-label-row">
                        <label for="password">MOT DE PASSE</label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                OUBLIÉ ?
                            </a>
                        @endif
                    </div>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" name="password" placeholder="Ton mot de passe" required
                            autocomplete="current-password">
                    </div>

                    @if ($errors->get('password'))
                        <div class="ind-auth-error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <label class="ind-auth-remember">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>GARDER MA SESSION OUVERTE</span>
                </label>

                <button type="submit" class="ind-auth-submit">
                    <span>ENTRER DANS INDOCILE</span>
                    <i class="bi bi-arrow-up-right"></i>
                </button>
            </form>

            <div class="ind-auth-switch">
                <span>PREMIÈRE VISITE ?</span>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}">
                        CRÉER MON COMPTE <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="ind-auth-legal">
                EN ENTRANT, TU REJOINS UN ESPACE DÉDIÉ À LA CULTURE
                ET À LA CRÉATION INDÉPENDANTES.
            </div>

        </div>
    </section>

</x-guest-layout>
