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
            <div class="login-tarjeta text-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logotipo institucional"
                     style="height: 130px; width: auto; margin: 0 auto;">

                <h1 class="mt-4 text-2xl font-bold" style="color: var(--brand-purple-dark);">
                    Sistema de mantenimiento de equipos
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Registro, seguimiento y entrega de equipos de cómputo.
                </p>

                <div class="mt-6">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary w-full">Ir al panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full">Iniciar sesión</a>
                    @endauth
                </div>

                <p class="mt-6 text-xs text-gray-400">
                    El acceso es solo para personal autorizado. Si necesitas una cuenta, solicítala al administrador.
                </p>
            </div>
        </div>
    </body>
</html>