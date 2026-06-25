<x-app-layout>
    <x-slot name="title">Nuevo producto</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Nuevo producto</h1>
            <p class="aqp-page-subtitle">Registra toda la información necesaria para publicarlo en la galería.</p>
        </div>
        <a href="{{ route('products.index') }}" class="aqp-button aqp-button-secondary">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Volver a productos
        </a>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container max-w-4xl">
            <div class="aqp-card">
                <div class="aqp-card-header">
                    <div>
                        <h2 class="aqp-section-title">Información del producto</h2>
                        <p class="aqp-section-copy">Los campos marcados por el navegador como obligatorios deben completarse.</p>
                    </div>
                    <x-icon name="box" class="w-7 h-7 text-blue-600" />
                </div>
                <div class="aqp-card-body">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @include('products._form')

                        <div class="aqp-form-actions">
                            <a href="{{ route('products.index') }}" class="aqp-button aqp-button-secondary">Cancelar</a>
                            <button type="submit" class="aqp-button aqp-button-primary">
                                <x-icon name="plus" class="w-4 h-4" />
                                Crear producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
