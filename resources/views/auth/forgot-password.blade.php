<x-guest-layout>
    <x-slot name="title">Recuperar contraseña</x-slot>

    <div class="aqp-auth-heading">
        <div class="aqp-eyebrow">Recupera el acceso</div>
        <h2>¿Olvidaste tu contraseña?</h2>
        <p>Escribe el correo asociado a tu cuenta y te enviaremos un enlace para crear una nueva contraseña.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Correo electrónico')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="nombre@correo.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-full">Enviar enlace de recuperación</x-primary-button>
    </form>

    <a href="{{ route('login') }}" class="aqp-auth-link mt-6 flex items-center justify-center gap-2">
        <x-icon name="arrow-left" class="w-4 h-4" />
        Volver al inicio de sesión
    </a>
</x-guest-layout>
