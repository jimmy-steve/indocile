@props([
    'code' => '404',
    'title' => 'Page introuvable',
    'message' => 'Cette page semble avoir pris le champ.',
    'detail' => 'Elle n’est pas ici. Et on a vérifié deux fois.',
    'label' => 'ERREUR SYSTÈME',
])

<!DOCTYPE html>
<html lang="fr-CA">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $code }} — {{ $title }} | INDOCILE</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800;900&family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --ind-black: #111111;
            --ind-red: #d92727;
            --ind-paper: #e8e3d5;
            --ind-white: #f5f2e9;
            --ind-grey: #777268;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--ind-black);
            color: var(--ind-paper);
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: .12;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.4'/%3E%3C/svg%3E");
            z-index: 0;
        }

        .error-shell {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 940px;
            border: 1px solid rgba(232, 227, 213, .2);
            background: var(--ind-paper);
            color: var(--ind-black);
            box-shadow: 12px 12px 0 var(--ind-red);
            transform: rotate(-.4deg);
        }

        .error-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 13px 22px;
            background: var(--ind-red);
            color: white;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .error-content {
            padding: clamp(28px, 7vw, 72px);
        }

        .error-brand {
            display: inline-block;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 23px;
            font-weight: 900;
            letter-spacing: 2px;
            border: 3px solid var(--ind-black);
            padding: 4px 12px;
            transform: rotate(-2deg);
        }

        .error-number {
            margin: 35px 0 0;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(100px, 22vw, 210px);
            line-height: .75;
            font-weight: 900;
            letter-spacing: -8px;
            color: var(--ind-red);
            text-shadow: 5px 5px 0 var(--ind-black);
        }

        .error-label {
            display: inline-block;
            margin-top: 28px;
            padding: 7px 12px;
            background: var(--ind-black);
            color: var(--ind-paper);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            transform: rotate(-1deg);
        }

        .error-title {
            margin: 18px 0 10px;
            max-width: 700px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(36px, 7vw, 65px);
            line-height: .95;
            font-weight: 900;
            text-transform: uppercase;
        }

        .error-message {
            max-width: 620px;
            font-size: clamp(15px, 2vw, 18px);
            font-weight: 700;
            line-height: 1.6;
        }

        .error-detail {
            max-width: 620px;
            margin-top: 12px;
            color: #625e55;
            font-size: 13px;
            line-height: 1.7;
        }

        .error-divider {
            width: 100%;
            height: 2px;
            margin: 32px 0 24px;
            background: repeating-linear-gradient(90deg,
                    var(--ind-black) 0 12px,
                    transparent 12px 19px);
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .error-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 13px 21px;
            background: var(--ind-red);
            border: 2px solid var(--ind-black);
            color: white;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-decoration: none;
            text-transform: uppercase;
            transition: .2s ease;
        }

        .error-button:hover {
            background: var(--ind-black);
            color: white;
            transform: translate(-3px, -3px);
            box-shadow: 4px 4px 0 var(--ind-red);
        }

        .error-button.secondary {
            background: transparent;
            color: var(--ind-black);
        }

        .error-button.secondary:hover {
            background: var(--ind-black);
            color: white;
        }

        .error-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 22px;
            background: var(--ind-black);
            color: var(--ind-paper);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .error-footer span:last-child {
            color: var(--ind-red);
        }

        @media (max-width: 520px) {
            .error-shell {
                box-shadow: 6px 6px 0 var(--ind-red);
            }

            .error-topbar,
            .error-footer {
                padding: 12px 15px;
                font-size: 9px;
            }

            .error-number {
                letter-spacing: -4px;
            }

            .error-content {
                padding: 30px 22px;
            }

            .error-actions {
                flex-direction: column;
            }

            .error-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="error-shell">
        <div class="error-topbar">
            <span>INDOCILE / INTERRUPTION</span>
            <span>CODE {{ $code }}</span>
        </div>

        <div class="error-content">
            <div class="error-brand">INDOCILE.</div>

            <div class="error-number">{{ $code }}</div>

            <div class="error-label">{{ $label }}</div>

            <h1 class="error-title">{{ $title }}</h1>

            <p class="error-message">{{ $message }}</p>

            <p class="error-detail">{{ $detail }}</p>

            <div class="error-divider"></div>

            <div class="error-actions">
                <a href="{{ url('/') }}" class="error-button">
                    <span>← Retour à l'accueil</span>
                </a>

                <a href="javascript:history.back()" class="error-button secondary">
                    Retour en arrière
                </a>
            </div>
        </div>

        <footer class="error-footer">
            <span>Le Web hors des rangs.</span>
            <span>On ne rentre pas dans le moule.</span>
        </footer>
    </main>
</body>

</html>
