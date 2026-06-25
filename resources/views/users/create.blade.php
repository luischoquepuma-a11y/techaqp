<x-app-layout>
    <x-slot name="title">Nuevo usuario</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Nuevo usuario</h1>
            <p class="aqp-page-subtitle">Crea una cuenta de cliente o administrador.</p>
        </div>
        <a href="{{ route('users.index') }}" class="aqp-button aqp-button-secondary">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver a usuarios
        </a>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container max-w-4xl">
            <div class="aqp-card">
                <div class="aqp-card-header">
                    <div>
                        <h2 class="aqp-section-title">Información de la cuenta</h2>
                        <p class="aqp-section-copy">El correo debe ser único y la contraseña debe confirmarse.</p>
                    </div>
                    <x-icon name="users" class="w-7 h-7 text-blue-600" />
                </div>
                <div class="aqp-card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        @include('users._form')

                        <div class="aqp-form-actions">
                            <a href="{{ route('users.index') }}" class="aqp-button aqp-button-secondary">Cancelar</a>
                            <button type="submit" class="aqp-button aqp-button-primary">
                                <x-icon name="plus" class="w-4 h-4" />
                                Crear usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
