<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#111111">

    <title>{{ config('app.name', 'INDOCILE') }}</title>

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="ind-layout">

    <div class="ind-app-wrapper">

        @include('layouts.navigation')

        @isset($header)
            <header class="ind-page-header">
                <div class="container-fluid px-4 px-lg-5">
                    <div class="ind-page-header-inner">
                        {{ $header }}
                    </div>
                </div>
            </header>
        @endisset

        <main class="ind-app-content">
            {{ $slot }}
        </main>

        <footer class="ind-app-footer">
            <div class="container-fluid px-4 px-lg-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <span>
                        INDOCILE<span class="ind-red">.</span>
                        <span class="ind-footer-copy">
                            © {{ date('Y') }} — TOUS DROITS RÉSERVÉS
                        </span>
                    </span>

                    <span class="ind-footer-baseline">
                        LE WEB EST À NOUS.
                    </span>
                </div>
            </div>
        </footer>

    </div>

    @stack('scripts')

</body>

</html>
