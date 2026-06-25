<section>
    <header class="flex items-start gap-3">
        <div class="aqp-empty-icon !w-11 !h-11 !m-0 !rounded-xl shrink-0">
            <x-icon name="user" class="w-6 h-6" />
        </div>
        <div>
            <h2 class="aqp-section-title">Información personal</h2>
            <p class="aqp-section-copy">Actualiza el nombre y correo electrónico asociados a tu cuenta.</p>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6">
        @csrf
        @method('patch')

        <div class="aqp-form-grid">
            <div>
                <x-input-label for="name" :value="__('Nombre completo')" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Correo electrónico')" />
                <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" />
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="aqp-alert aqp-alert-info mt-4 mb-0">
                <x-icon name="mail" class="w-5 h-5 shrink-0" />
                <div>
                    <p>Tu dirección de correo todavía no está verificada.</p>
                    <button form="send-verification" class="mt-1 underline font-extrabold">Reenviar correo de verificación</button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-emerald-700">Se envió un nuevo enlace de verificación.</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="aqp-form-actions">
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="mr-auto text-xs font-bold text-emerald-700">
                    Información guardada.
                </p>
            @endif

            <button type="submit" class="aqp-button aqp-button-primary">
                <x-icon name="check" class="w-4 h-4" />
                Guardar información
            </button>
        </div>
    </form>
</section>
