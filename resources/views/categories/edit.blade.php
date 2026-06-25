<x-app-layout>
    <x-slot name="title">Editar categoría</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Editar categoría</h1>
            <p class="aqp-page-subtitle">Actualiza el nombre o la descripción de {{ $category->name }}.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="aqp-button aqp-button-secondary">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver a categorías
        </a>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container max-w-3xl">
            <div class="aqp-card">
                <div class="aqp-card-header">
                    <div>
                        <h2 class="aqp-section-title">Información de la categoría</h2>
                        <p class="aqp-section-copy">Al cambiar el nombre también se actualizará su slug.</p>
                    </div>
                    <x-icon name="edit" class="w-7 h-7 text-blue-600" />
                </div>
                <div class="aqp-card-body">
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('categories._form')

                        <div class="aqp-form-actions">
                            <a href="{{ route('categories.index') }}" class="aqp-button aqp-button-secondary">Cancelar</a>
                            <button type="submit" class="aqp-button aqp-button-primary">
                                <x-icon name="check" class="w-4 h-4" />
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
