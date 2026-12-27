<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'INDOCILE') }}</title>

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    {{--
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800;900&family=DM+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"> --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=DM+Sans:wght@400;500;600;700;800&family=Permanent+Marker&family=Rock+Salt&display=swap"
        rel="stylesheet">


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
                <div class="d-flex justify-content-between flex-wrap gap-3">
                    <span>INDOCILE © {{ date('Y') }}</span>
                    <span class="ind-footer-baseline">LE WEB EST À NOUS.</span>
                </div>
            </div>
        </footer>

    </div>

    @stack('scripts')

</body>

</html>
