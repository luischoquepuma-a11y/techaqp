<x-app-layout>
    <x-slot name="title">Nueva categoría</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Nueva categoría</h1>
            <p class="aqp-page-subtitle">Organiza el catálogo con una nueva agrupación de productos.</p>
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
                        <p class="aqp-section-copy">El nombre aparecerá en filtros, tablas y tarjetas de producto.</p>
                    </div>
                    <x-icon name="category" class="w-7 h-7 text-blue-600" />
                </div>
                <div class="aqp-card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        @include('categories._form')

                        <div class="aqp-form-actions">
                            <a href="{{ route('categories.index') }}" class="aqp-button aqp-button-secondary">Cancelar</a>
                            <button type="submit" class="aqp-button aqp-button-primary">
                                <x-icon name="plus" class="w-4 h-4" />
                                Crear categoría
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
