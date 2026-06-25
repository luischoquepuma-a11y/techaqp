<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' · ' : '' }}{{ config('app.name', 'Tech AQP') }}</title>

        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-tech-aqp.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo-tech-aqp.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="aqp-auth-shell">
            <aside class="aqp-auth-showcase">
                <a href="{{ route('login') }}" class="aqp-auth-brand">
                    <span class="aqp-brand-mark">
                        <img src="{{ asset('images/logo-tech-aqp.png') }}" alt="" aria-hidden="true">
                    </span>
                    <span>Tech AQP</span>
                </a>

                <div class="aqp-auth-message">
                    <div class="aqp-auth-kicker">
                        <x-icon name="sparkles" class="w-4 h-4" />
                        Tecnología para avanzar
                    </div>
                    <h1>Tu próximo equipo está <span>más cerca.</span></h1>
                    <p>Explora productos tecnológicos seleccionados, administra tu carrito y compra con una experiencia clara y segura.</p>
                </div>

                <div class="aqp-auth-points">
                    <span class="aqp-auth-point">Catálogo actualizado</span>
                    <span class="aqp-auth-point">Pago seguro con Stripe</span>
                    <span class="aqp-auth-point">Control de stock</span>
                </div>
            </aside>

            <main class="aqp-auth-main">
                <div class="aqp-auth-card">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
