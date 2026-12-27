<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INDOCILE — Le Web hors des rangs.</title>

    <meta name="description"
        content="INDOCILE. Le Web n'est pas fait pour plaire à tout le monde. Et c'est très bien comme ça.">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>

<body>

    <main class="container py-5">

        <div class="d-flex justify-content-between align-items-center border-bottom border-dark pb-3 mb-5">
            <a href="/" class="fw-black fs-3">
                INDOCILE<span class="text-danger">.</span>
            </a>

            <span class="small text-uppercase fw-bold">
                Le Web hors des rangs.
            </span>
        </div>

        <section class="py-5">
            <span class="indocile-stamp mb-4">
                Média indépendant / Depuis le Web
            </span>

            <h1 class="display-1 fw-bold text-uppercase mt-4">
                LE WEB<br>
                <span class="text-danger">HORS DES</span><br>
                RANGS.
            </h1>

            <p class="fs-4 mt-4" style="max-width: 650px;">
                Le Web n'est pas fait pour plaire à tout le monde.
                Et c'est très bien comme ça.
            </p>

            <div class="mt-5">
                <a href="#univers" class="btn btn-dark btn-lg rounded-0 px-4">
                    EXPLORER INDOCILE
                    <i class="bi bi-arrow-down ms-2"></i>
                </a>
            </div>
        </section>

        <section id="univers" class="indocile-bg-black p-4 p-md-5 mt-5">
            <span class="text-danger fw-bold small">
                001 / NOTRE TERRITOIRE
            </span>

            <h2 class="display-5 fw-bold text-uppercase mt-3">
                UN WEB PLUS LIBRE.
            </h2>

            <p class="text-light mt-3">
                Culture indépendante, musique, création, communautés
                et découvertes. Un espace pour celles et ceux qui
                refusent de rentrer dans le moule.
            </p>
        </section>

        <footer class="border-top border-dark mt-5 pt-4">
            <div class="d-flex justify-content-between flex-wrap gap-3">
                <strong>INDOCILE © {{ date('Y') }}</strong>
                <span class="small text-uppercase">Le Web est à nous.</span>
            </div>
        </footer>

    </main>

</body>

</html>
