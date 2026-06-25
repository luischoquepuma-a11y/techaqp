<x-app-layout>
    <x-slot name="title">Mi perfil</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Configuración de cuenta</div>
            <h1 class="aqp-page-title">Mi perfil</h1>
            <p class="aqp-page-subtitle">Administra tus datos personales, contraseña y opciones de seguridad.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="aqp-avatar !w-12 !h-12">
                {{ collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}
            </div>
            <div>
                <div class="text-sm font-extrabold text-slate-800">{{ $user->name }}</div>
                <div class="mt-1 text-xs text-slate-500">{{ $user->isAdmin() ? 'Administrador' : 'Cliente' }}</div>
            </div>
        </div>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container space-y-5">
            <div class="aqp-card">
                <div class="aqp-card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="aqp-card">
                <div class="aqp-card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="aqp-card border-red-200/80">
                <div class="aqp-card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
