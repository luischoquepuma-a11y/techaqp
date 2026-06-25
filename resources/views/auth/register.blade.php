<x-guest-layout>
    <x-slot name="title">Crear cuenta</x-slot>

    <div class="aqp-auth-heading">
        <div class="aqp-eyebrow">Únete a Tech AQP</div>
        <h2>Crea tu cuenta</h2>
        <p>Regístrate para guardar tu carrito y completar tus compras de forma segura.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nombre completo')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Tu nombre" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nombre@correo.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirmar contraseña')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repite tu contraseña" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <x-primary-button class="w-full mt-2">
            Crear cuenta
            <x-icon name="arrow-right" class="w-4 h-4" />
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-500">
        ¿Ya tienes una cuenta?
        <a href="{{ route('login') }}" class="aqp-auth-link ml-1">Iniciar sesión</a>
    </p>
</x-guest-layout>
