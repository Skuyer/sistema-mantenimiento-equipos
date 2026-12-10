<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Mantenimiento de equipos') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="login-fondo">
            <div class="login-tarjeta">
                <div class="text-center mb-6">
                    <img src="{{ asset('images/logo.png') }}" alt="Logotipo institucional"
                         style="height: 110px; width: auto; margin: 0 auto;">
                    <h1 class="mt-3 text-lg font-semibold" style="color: var(--brand-purple-dark);">
                        Sistema de mantenimiento de equipos
                    </h1>
                    <p class="text-sm text-gray-500">Inicia sesión para continuar</p>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>