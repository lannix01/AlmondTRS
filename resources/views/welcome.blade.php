<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Almond TRS') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="app-shell flex items-center justify-center">
            <main class="surface-card w-full max-w-xl px-8 py-12 text-center sm:px-10">
                <p class="page-kicker text-muted"></p>
                <h1 class="page-title mt-5 text-slate-950">ALMOND TRANSPORT AND LOGISTICS COMPANY</h1>
                <p class="mt-5 text-base leading-8 text-slate-600">
                    One internal workspace for transportation and property rental operations.
                </p>

                <div class="mt-8">
                    <a href="{{ route('login') }}" class="primary-action min-w-40">
                        Sign In
                    </a>
                </div>
            </main>
        </div>
    </body>
</html>
