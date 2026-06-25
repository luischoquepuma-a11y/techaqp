<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tech AQP</title>
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-tech-aqp.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-tech-aqp.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="aqp-auth-shell">
        <section class="aqp-auth-showcase !col-span-full">
            <a href="{{ route('login') }}" class="aqp-auth-brand">
                <span class="aqp-brand-mark">
                    <img src="{{ asset('images/logo-tech-aqp.png') }}" alt="" aria-hidden="true">
                </span>
                <span>Tech AQP</span>
            </a>
            <div class="aqp-auth-message">
                <div class="aqp-auth-kicker"><x-icon name="sparkles" class="w-4 h-4" /> Tecnología para avanzar</div>
                <h1>Tu próximo equipo está <span>más cerca.</span></h1>
                <p>Descubre productos tecnológicos, administra tu carrito y compra con seguridad.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="aqp-button aqp-button-primary">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="aqp-button border-white/20 bg-white/10 text-white hover:bg-white/20">Crear cuenta</a>
                </div>
            </div>
            <div class="aqp-auth-points">
                <span class="aqp-auth-point">Catálogo actualizado</span>
                <span class="aqp-auth-point">Pago seguro</span>
                <span class="aqp-auth-point">Control de stock</span>
            </div>
        </section>
    </main>
</body>
</html>
