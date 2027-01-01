<x-guest-layout>

    <section class="ind-auth-page ind-auth-register mt-4 mb-4">

        <div class="ind-auth-poster">
            <div class="ind-auth-poster-top">
                <span>INDOCILE / 002</span>
                <span>NOUVELLE ADHÉSION</span>
            </div>

            <div class="ind-auth-poster-content">
                <div class="ind-auth-stamp">FAIS PARTIE DU MOUVEMENT</div>

                <div class="ind-auth-big-title">
                    LE WEB<br>
                    <span>EST À NOUS.</span>
                </div>

                <p class="ind-auth-poster-description">
                    Découvre des artistes, partage tes trouvailles,
                    fais connaître tes projets et participe à une
                    culture qui ne demande pas la permission.
                </p>

                <div class="ind-auth-poster-bottom">
                    <span>PAS DE FRONTIÈRES CRÉATIVES.</span>
                    <span>PAS DE FORMAT IMPOSÉ.</span>
                </div>
            </div>

            <div class="ind-auth-poster-number">02</div>
        </div>

        <div class="ind-auth-form-panel">

            <div class="ind-auth-eyebrow">
                <span class="ind-auth-dot"></span>
                LA COMMUNAUTÉ / INSCRIPTION
            </div>

            <h1 class="ind-auth-heading">
                PRENDS<br>TA PLACE<span>.</span>
            </h1>

            <p class="ind-auth-intro">
                Crée ton compte. Le reste, c'est à toi de l'écrire.
            </p>

            <form method="POST" action="{{ route('register') }}" class="ind-auth-form">
                @csrf

                <div class="ind-auth-field">
                    <label for="name">TON NOM</label>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-person"></i>
                        <input id="name" type="text" name="name" value="{{ old('name') }}"
                            placeholder="Comment tu t'appelles ?" required autofocus autocomplete="name">
                    </div>

                    @if ($errors->get('name'))
                        <div class="ind-auth-error">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <div class="ind-auth-field">
                    <label for="email">TON ADRESSE COURRIEL</label>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="ton@adresse.com" required autocomplete="username">
                    </div>

                    @if ($errors->get('email'))
                        <div class="ind-auth-error">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="ind-auth-field">
                    <label for="password">CHOISIS UN MOT DE PASSE</label>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" name="password" placeholder="Minimum 8 caractères"
                            required autocomplete="new-password">
                    </div>

                    @if ($errors->get('password'))
                        <div class="ind-auth-error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <div class="ind-auth-field">
                    <label for="password_confirmation">CONFIRME TON MOT DE PASSE</label>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-shield-check"></i>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            placeholder="Entre-le une deuxième fois" required autocomplete="new-password">
                    </div>

                    @if ($errors->get('password_confirmation'))
                        <div class="ind-auth-error">
                            {{ $errors->first('password_confirmation') }}
                        </div>
                    @endif
                </div>

                <button type="submit" class="ind-auth-submit">
                    <span>CRÉER MON COMPTE</span>
                    <i class="bi bi-arrow-up-right"></i>
                </button>
            </form>

            <div class="ind-auth-switch">
                <span>DÉJÀ DANS LE MOUVEMENT ?</span>

                <a href="{{ route('login') }}">
                    ME CONNECTER <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="ind-auth-legal">
                EN CRÉANT TON COMPTE, TU ACCEPTES LES CONDITIONS
                D'UTILISATION ET LA POLITIQUE DE CONFIDENTIALITÉ.
            </div>

        </div>
    </section>

</x-guest-layout>
