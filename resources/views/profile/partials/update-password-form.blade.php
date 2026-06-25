<section>
    <header class="flex items-start gap-3">
        <div class="aqp-empty-icon !w-11 !h-11 !m-0 !rounded-xl shrink-0">
            <x-icon name="lock" class="w-6 h-6" />
        </div>
        <div>
            <h2 class="aqp-section-title">Actualizar contraseña</h2>
            <p class="aqp-section-copy">Usa una contraseña larga y única para mantener tu cuenta protegida.</p>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6">
        @csrf
        @method('put')

        <div class="aqp-form-grid">
            <div class="aqp-form-full">
                <x-input-label for="update_password_current_password" :value="__('Contraseña actual')" />
                <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" />
            </div>

            <div>
                <x-input-label for="update_password_password" :value="__('Nueva contraseña')" />
                <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" />
            </div>

            <div>
                <x-input-label for="update_password_password_confirmation" :value="__('Confirmar contraseña')" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
            </div>
        </div>

        <div class="aqp-form-actions">
            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="mr-auto text-xs font-bold text-emerald-700">
                    Contraseña actualizada.
                </p>
            @endif

            <button type="submit" class="aqp-button aqp-button-primary">
                <x-icon name="shield" class="w-4 h-4" />
                Actualizar contraseña
            </button>
        </div>
    </form>
</section>
