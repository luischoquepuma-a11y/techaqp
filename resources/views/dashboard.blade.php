<x-app-layout>
    <x-slot name="title">Panel</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Tech AQP</div>
            <h1 class="aqp-page-title">Panel principal</h1>
            <p class="aqp-page-subtitle">Accede rápidamente a las principales áreas de la aplicación.</p>
        </div>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('gallery.index') }}" class="aqp-card aqp-card-body hover:-translate-y-1 transition-transform">
                    <x-icon name="shop" class="w-8 h-8 text-blue-600" />
                    <h2 class="aqp-section-title mt-4">Tienda</h2>
                    <p class="aqp-section-copy">Explora todos los productos disponibles.</p>
                </a>
                @if(!Auth::user()->isAdmin())
                    <a href="{{ route('cart.index') }}" class="aqp-card aqp-card-body hover:-translate-y-1 transition-transform">
                        <x-icon name="cart" class="w-8 h-8 text-blue-600" />
                        <h2 class="aqp-section-title mt-4">Carrito</h2>
                        <p class="aqp-section-copy">Revisa los productos que deseas comprar.</p>
                    </a>
                @else
                    <a href="{{ route('products.index') }}" class="aqp-card aqp-card-body hover:-translate-y-1 transition-transform">
                        <x-icon name="box" class="w-8 h-8 text-blue-600" />
                        <h2 class="aqp-section-title mt-4">Productos</h2>
                        <p class="aqp-section-copy">Administra catálogo, precios e inventario.</p>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="aqp-card aqp-card-body hover:-translate-y-1 transition-transform">
                    <x-icon name="user" class="w-8 h-8 text-blue-600" />
                    <h2 class="aqp-section-title mt-4">Mi perfil</h2>
                    <p class="aqp-section-copy">Actualiza tus datos y seguridad.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
