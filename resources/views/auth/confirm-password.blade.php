<x-guest-layout>
    <x-slot name="title">Confirmar contraseña</x-slot>

    <div class="aqp-auth-heading">
        <div class="aqp-eyebrow">Área protegida</div>
        <h2>Confirma tu identidad</h2>
        <p>Por seguridad, escribe nuevamente tu contraseña antes de continuar.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" autofocus />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-full">Confirmar y continuar</x-primary-button>
    </form>
</x-guest-layout>
