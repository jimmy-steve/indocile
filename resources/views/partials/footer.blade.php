<footer class="ind-footer">

    <div class="container-fluid px-4 px-lg-5">

        <div class="row gy-5">

            <div class="col-lg-5">

                <a href="{{ url('/') }}" class="ind-footer-logo">
                    INDOCILE<span>.</span>
                </a>

                <p class="ind-footer-description">
                    Le Web n'est pas fait pour plaire à tout le monde.
                    Et c'est très bien comme ça.
                </p>

                <div class="ind-footer-stamp">
                    INDÉPENDANT DEPUIS LE PREMIER CLIC
                </div>

            </div>

            <div class="col-6 col-lg-2">

                <h3>EXPLORER</h3>

                <ul>
                    <li><a href="{{ url('/culture') }}">Culture</a></li>
                    <li><a href="{{ url('/musique') }}">Musique</a></li>
                    <li><a href="{{ url('/artistes') }}">Artistes</a></li>
                    <li><a href="{{ url('/fanzines') }}">Fanzines</a></li>
                </ul>

            </div>

            <div class="col-6 col-lg-2">

                <h3>PARTICIPER</h3>

                <ul>
                    <li><a href="{{ url('/repertoire') }}">Répertoire</a></li>
                    <li><a href="{{ url('/communaute') }}">Communauté</a></li>
                    <li><a href="#">Proposer un contenu</a></li>
                    <li><a href="#">Devenir membre</a></li>
                </ul>

            </div>

            <div class="col-lg-3">

                <h3>LE MANIFESTE</h3>

                <p class="ind-footer-manifesto">
                    Moins d'algorithmes.<br>
                    Plus de découvertes.<br>
                    Moins de conformisme.<br>
                    Plus de liberté.
                </p>

            </div>

        </div>

        <div class="ind-footer-bottom">

            <span>
                © {{ date('Y') }} INDOCILE. TOUS DROITS RÉSERVÉS.
            </span>

            <span>
                FAIT AVEC UN PEU DE RÉBELLION.
            </span>

            <a href="{{ url('/') }}">RETOUR EN HAUT ↑</a>

        </div>

    </div>

</footer>
