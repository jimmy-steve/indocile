<x-app-layout>

    <x-slot name="header">
        <div class="container-fluid px-4 px-lg-5 ind-page-header-inner">
            <span class="ind-eyebrow ind-red">INDOCILE / RÉFÉRENCE VISUELLE</span>
            <h1>DESIGN SYSTEM<span class="ind-red">.</span></h1>
            <p>La palette, les composants et les règles visuelles du Web hors des rangs.</p>
        </div>
    </x-slot>

    <div class="ind-ds">
        <div class="container-fluid px-4 px-lg-5">

            <section class="ind-ds-intro mb-5">
                <span class="ind-stamp">DOCUMENT INTERNE / 001</span>
                <h1 class="ind-display mt-4">UNE IDENTITÉ.<br><span class="ind-text-red">AUCUN MOULE.</span></h1>
                <p class="lead mb-4">INDOCILE assume une esthétique éditoriale, brute et indépendante : papier, encre,
                    rouge signalétique et typographie massive.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#palette" class="ind-btn">Voir la palette <i class="bi bi-arrow-down"></i></a>
                    <a href="#composants" class="ind-btn ind-btn-ghost">Voir les composants</a>
                </div>
            </section>

            <section id="palette" class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>001 / COULEURS</span>
                    <h2>La palette officielle</h2>
                </div>
                <p class="mb-4">Les cinq couleurs de marque sont la base. Les teintes fonctionnelles servent
                    uniquement aux états d'interface.</p>

                <h3 class="h5 mb-3">Couleurs principales</h3>
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md">
                        <div class="ind-swatch ind-swatch-black"><strong>Noir charbon</strong><code>#111111</code></div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="ind-swatch ind-swatch-red"><strong>Rouge indocile</strong><code>#D92727</code></div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="ind-swatch ind-swatch-paper"><strong>Papier</strong><code>#E8E3D5</code></div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="ind-swatch ind-swatch-grey"><strong>Gris encre</strong><code>#292929</code></div>
                    </div>
                    <div class="col-6 col-md">
                        <div class="ind-swatch ind-swatch-white"><strong>Blanc cassé</strong><code>#F5F2E9</code></div>
                    </div>
                </div>

                <h3 class="h5 mb-3">Couleurs secondaires et fonctionnelles</h3>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="ind-swatch ind-swatch-muted"><strong>Texte secondaire</strong><code>#777268</code>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="ind-swatch ind-swatch-success"><strong>Succès</strong><code>#287A4B</code></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="ind-swatch ind-swatch-warning"><strong>Attention</strong><code>#C28A20</code></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="ind-swatch ind-swatch-info"><strong>Information</strong><code>#356D8A</code></div>
                    </div>
                </div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>002 / TYPOGRAPHIE</span>
                    <h2>Les caractères</h2>
                </div>
                <div class="ind-ds-demo-panel mb-3">
                    <span class="ind-kicker">Typographie d'affichage / Impact</span>
                    <div class="ind-display ind-ds-type-xl mt-3">LE WEB<br><span class="ind-text-red">LIBRE.</span>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="ind-ds-demo-panel h-100">
                            <span class="ind-kicker">Titre de section</span>
                            <h2 class="ind-ds-type-lg mt-3">HORS DES RANGS.</h2>
                            <p class="text-secondary mb-0">Impact / Arial Narrow / fallback sans-serif</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="ind-ds-demo-panel h-100">
                            <span class="ind-kicker">Texte courant / Arial</span>
                            <p class="ind-ds-type-body mt-3">Un espace pour les idées, les artistes, les médias et les
                                initiatives qui préfèrent tracer leur propre chemin. Une interface lisible, sans perdre
                                son caractère.</p>
                            <small class="text-secondary">Petit texte / métadonnées / légendes</small>
                        </div>
                    </div>
                </div>
            </section>

            <section id="composants" class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>003 / BOUTONS</span>
                    <h2>Actions et liens</h2>
                </div>
                <div class="ind-ds-demo-panel">
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#" class="ind-btn">Action principale <i class="bi bi-arrow-up-right"></i></a>
                        <a href="#" class="ind-btn ind-btn-red">Action rouge <i class="bi bi-plus-lg"></i></a>
                        <a href="#" class="ind-btn ind-btn-ghost">Action secondaire</a>
                        <a href="#" class="ind-btn ind-btn-light">Action claire</a>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <button class="btn btn-primary">Bootstrap primary</button>
                        <button class="btn btn-dark">Bootstrap dark</button>
                        <button class="btn btn-outline-dark">Contour noir</button>
                        <button class="btn btn-outline-danger">Contour rouge</button>
                    </div>
                </div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>004 / BADGES</span>
                    <h2>Étiquettes et statuts</h2>
                </div>
                <div class="ind-ds-demo-panel d-flex flex-wrap align-items-center gap-3">
                    <span class="ind-badge">Éditorial</span>
                    <span class="ind-badge ind-badge-red">À la une</span>
                    <span class="ind-badge ind-badge-paper">Brouillon</span>
                    <span class="ind-badge ind-badge-success">Publié</span>
                    <span class="ind-stamp">Indépendant</span>
                    <span class="badge text-bg-danger">Nouveau</span>
                    <span class="badge text-bg-dark">Archive</span>
                </div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>005 / CARTES</span>
                    <h2>Blocs éditoriaux</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="ind-card h-100">
                            <div class="ind-card-header d-flex justify-content-between"><span>01 / Découverte</span><i
                                    class="bi bi-arrow-up-right"></i></div>
                            <div class="card-body">
                                <span class="ind-kicker">Culture indépendante</span>
                                <h3 class="h2 mt-2">Les voix hors cadre.</h3>
                                <p>Une carte simple pour mettre en valeur un article, un projet ou une découverte.</p>
                                <a href="#" class="fw-bold text-uppercase small">Lire la suite →</a>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="ind-card ind-card-dark h-100">
                            <div class="ind-card-header">02 / Mise en évidence</div>
                            <div class="card-body">
                                <span class="ind-kicker">Sélection</span>
                                <h3 class="h2 mt-2">Pas de permission à demander.</h3>
                                <p class="text-white-50">Une variante sombre pour les contenus importants.</p>
                                <a href="#" class="fw-bold text-uppercase small text-white">Explorer →</a>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="ind-card ind-card-red h-100">
                            <div class="ind-card-header border-white border-opacity-25">03 / Appel</div>
                            <div class="card-body">
                                <span class="ind-eyebrow">Participe au mouvement</span>
                                <h3 class="h2 mt-2">Le Web est à nous.</h3>
                                <p>Une carte rouge pour une action ou un message qui doit ressortir.</p>
                                <a href="#" class="fw-bold text-uppercase small text-white">Proposer →</a>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>006 / FORMULAIRES</span>
                    <h2>Champs et saisie</h2>
                </div>
                <div class="ind-ds-demo-panel">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="ds-name">Nom</label>
                                <input class="form-control" id="ds-name" type="text" placeholder="Ton nom">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="ds-email">Adresse courriel</label>
                                <input class="form-control" id="ds-email" type="email"
                                    placeholder="nom@exemple.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="ds-category">Catégorie</label>
                                <select class="form-select" id="ds-category">
                                    <option selected>Choisir une catégorie</option>
                                    <option>Musique</option>
                                    <option>Culture</option>
                                    <option>Arts visuels</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="ds-message">Message</label>
                                <textarea class="form-control" id="ds-message" rows="4" placeholder="Écris quelque chose..."></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="ds-check">
                                    <label class="form-check-label" for="ds-check">Je confirme avoir lu les
                                        conditions.</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>007 / MESSAGES</span>
                    <h2>Alertes et notifications</h2>
                </div>
                <div class="alert alert-primary mb-3" role="alert"><strong>À savoir.</strong> Ceci est un exemple de
                    message informatif.</div>
                <div class="alert alert-success mb-3" role="alert"><strong>Tout est en ordre.</strong> Exemple de
                    confirmation.</div>
                <div class="alert alert-warning mb-3" role="alert"><strong>Attention.</strong> Exemple de message à
                    surveiller.</div>
                <div class="alert alert-danger mb-0" role="alert"><strong>Une erreur est survenue.</strong> Exemple
                    de message d'erreur.</div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>008 / TABLEAUX</span>
                    <h2>Informations structurées</h2>
                </div>
                <div class="table-responsive ind-ds-demo-panel">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Contenu</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Nouvelle scène locale</td>
                                <td>Musique</td>
                                <td><span class="ind-badge ind-badge-success">Publié</span></td>
                                <td class="text-end"><a href="#">Consulter</a></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Le fanzine du mois</td>
                                <td>Édition</td>
                                <td><span class="ind-badge ind-badge-paper">Brouillon</span></td>
                                <td class="text-end"><a href="#">Modifier</a></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Appel aux artistes</td>
                                <td>Communauté</td>
                                <td><span class="ind-badge ind-badge-red">À réviser</span></td>
                                <td class="text-end"><a href="#">Consulter</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="ind-ds-section">
                <div class="ind-ds-section-title">
                    <span>009 / TEXTURES</span>
                    <h2>Le papier et l'impression</h2>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="ind-ds-pattern p-4 d-flex align-items-end"><span class="ind-stamp">Photocopie /
                                001</span></div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 ind-bg-black h-100 d-flex flex-column justify-content-between"><span
                                class="ind-eyebrow ind-text-red">Manifeste</span>
                            <div class="ind-display display-4">FAIS<br>DU BRUIT.</div><span
                                class="small text-white-50">INDOCILE — LE WEB HORS DES RANGS.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="pt-5">
                <div class="ind-bg-red p-4 p-lg-5">
                    <span class="ind-eyebrow">010 / LA RÈGLE</span>
                    <h2 class="display-3 mb-3">DU CARACTÈRE.<br>PAS DU BRUIT INUTILE.</h2>
                    <p class="lead mb-4">Chaque élément doit rester lisible, accessible et cohérent avec l'identité
                        INDOCILE.</p>
                    <a href="#palette" class="ind-btn ind-btn-light">Retour en haut <i
                            class="bi bi-arrow-up"></i></a>
                </div>
            </section>

        </div>
    </div>

</x-app-layout>
