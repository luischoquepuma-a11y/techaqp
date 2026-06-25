<section>
    <header class="flex items-start gap-3">
        <div class="aqp-empty-icon !w-11 !h-11 !m-0 !rounded-xl !bg-red-50 !text-red-600 shrink-0">
            <x-icon name="trash" class="w-6 h-6" />
        </div>
        <div>
            <h2 class="aqp-section-title text-red-700">Eliminar cuenta</h2>
            <p class="aqp-section-copy">Esta acción elimina permanentemente tu cuenta y sus datos asociados. No puede deshacerse.</p>
        </div>
    </header>

    <div class="mt-6">
        <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
            <x-icon name="trash" class="w-4 h-4" />
            Eliminar mi cuenta
        </x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8">
            @csrf
            @method('delete')

            <div class="aqp-empty-icon !w-12 !h-12 !m-0 !rounded-xl !bg-red-50 !text-red-600">
                <x-icon name="alert" class="w-7 h-7" />
            </div>

            <h2 class="mt-5 text-xl font-extrabold tracking-[-.035em] text-slate-900">¿Eliminar tu cuenta permanentemente?</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Todos los recursos y datos relacionados serán eliminados. Escribe tu contraseña para confirmar esta decisión.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Contraseña actual" />
                <x-text-input id="password" name="password" type="password" placeholder="Tu contraseña" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                <x-danger-button>Eliminar cuenta definitivamente</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
