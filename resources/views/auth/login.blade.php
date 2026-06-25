<x-guest-layout>
    <x-slot name="title">Iniciar sesión</x-slot>

    <div class="aqp-auth-heading">
        <div class="aqp-eyebrow">Bienvenido de nuevo</div>
        <h2>Inicia sesión</h2>
        <p>Accede a tu cuenta para explorar la tienda, administrar tu carrito y realizar compras.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->has('session'))
        <div class="aqp-alert aqp-alert-error" role="alert">
            <x-icon name="alert" class="w-5 h-5 shrink-0" />
            <span>{{ $errors->first('session') }}</span>
        </div>
    @endif

    @if ($errors->has('credentials'))
        <div class="aqp-alert aqp-alert-error" role="alert">
            <x-icon name="alert" class="w-5 h-5 shrink-0" />
            <span>{{ $errors->first('credentials') }}</span>
        </div>
    @endif

    <div class="aqp-demo-box">
        <strong class="text-slate-700">Cuentas de demostración</strong><br>
        Administrador: admin@techaqp.com / admin123<br>
        Cliente: user@techaqp.com / user123
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nombre@correo.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-4">
                <x-input-label for="password" :value="__('Contraseña')" />
                @if (Route::has('password.request'))
                    <a class="aqp-auth-link mb-2" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 text-xs font-semibold text-slate-500 cursor-pointer">
            <input id="remember_me" type="checkbox" class="aqp-checkbox" name="remember">
            <span>Recordarme en este dispositivo</span>
        </label>

        <x-primary-button class="w-full">
            Iniciar sesión
            <x-icon name="arrow-right" class="w-4 h-4" />
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-500">
        ¿No tienes una cuenta?
        <a href="{{ route('register') }}" class="aqp-auth-link ml-1">Crear cuenta</a>
    </p>
</x-guest-layout>
