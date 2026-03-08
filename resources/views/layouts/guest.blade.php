<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Almond') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="page-shell mx-auto flex w-full max-w-5xl flex-col items-center px-6 py-12 sm:px-8">
            <div class="w-full max-w-2xl text-center">
                <a href="/" class="page-title text-slate-950">ALMOND SYSTEM</a>
                <p class="mt-4 text-sm text-muted sm:text-base">
                    Internal access for transport and rentals operations.
                </p>
            </div>

            <div class="mt-10 w-full max-w-md">
                <div class="surface-card px-6 py-8 sm:px-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
