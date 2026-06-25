<x-guest-layout>
    <x-slot name="title">Verificar correo</x-slot>

    <div class="aqp-auth-heading">
        <div class="aqp-eyebrow">Un paso más</div>
        <h2>Verifica tu correo</h2>
        <p>Enviamos un enlace de verificación a tu correo. Ábrelo para confirmar tu dirección y terminar de proteger tu cuenta.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="aqp-alert aqp-alert-success">
            <x-icon name="check" class="w-5 h-5 shrink-0" />
            <span>Enviamos un nuevo enlace de verificación a tu correo electrónico.</span>
        </div>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">Reenviar correo de verificación</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="aqp-button aqp-button-secondary w-full">Cerrar sesión</button>
        </form>
    </div>
</x-guest-layout>
