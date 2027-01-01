<x-guest-layout>

    <div class="ind-forgot-password">
        <div class="ind-auth-brand">
            <span class="ind-auth-brand-mark">INDOCILE</span>
            <span class="ind-auth-brand-tagline">LE WEB HORS DES RANGS.</span>
        </div>

        <div class="ind-auth-card">

            <div class="ind-auth-kicker">
                <span class="ind-auth-kicker-line"></span>
                SERVICE DE RÉCUPÉRATION
                <span class="ind-auth-kicker-number">001</span>
            </div>

            <h1 class="ind-auth-title">
                MOT DE PASSE<br>
                <span>OUBLIÉ ?</span>
            </h1>

            <p class="ind-auth-description">
                Ça arrive même aux meilleurs.
                Inscris ton adresse courriel et nous t'enverrons
                un lien pour créer un nouveau mot de passe.
            </p>

            <x-auth-session-status class="ind-auth-status" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="ind-auth-field">

                    <label for="email" class="ind-auth-label">
                        TON ADRESSE COURRIEL
                    </label>

                    <div class="ind-auth-input-wrap">
                        <i class="bi bi-envelope"></i>

                        <input id="email" class="ind-auth-input" type="email" name="email"
                            value="{{ old('email') }}" placeholder="toi@exemple.ca" required autofocus
                            autocomplete="email">
                    </div>

                    @if ($errors->get('email'))
                        <div class="ind-auth-error">
                            @foreach ($errors->get('email') as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                </div>

                <button type="submit" class="ind-auth-submit">
                    <span>ENVOYER LE LIEN</span>
                    <i class="bi bi-arrow-up-right"></i>
                </button>

            </form>

            <div class="ind-auth-back">
                <a href="{{ route('login') }}">
                    <i class="bi bi-arrow-left"></i>
                    RETOUR À LA CONNEXION
                </a>
            </div>

        </div>

        <div class="ind-auth-footer">
            <span>INDOCILE — 100 % INDÉPENDANT</span>
            <span>REPRENDS TA PLACE.</span>
        </div>

    </div>

</x-guest-layout>
