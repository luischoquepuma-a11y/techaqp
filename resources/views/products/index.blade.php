<x-app-layout>
    <x-slot name="title">Productos</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Productos</h1>
            <p class="aqp-page-subtitle">Gestiona precios, inventario, categorías, imágenes y publicación en la tienda.</p>
        </div>
        <a href="{{ route('products.create') }}" class="aqp-button aqp-button-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Nuevo producto
        </a>
    </x-slot>

    <div class="aqp-page">
        <div class="aqp-container">
            @if(session('success'))
                <div class="aqp-alert aqp-alert-success">
                    <x-icon name="check" class="w-5 h-5 shrink-0" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="aqp-stat-grid mb-5">
                <div class="aqp-stat">
                    <span class="aqp-stat-value">{{ $products->count() }}</span>
                    <span class="aqp-stat-label">Productos registrados</span>
                </div>
                <div class="aqp-stat">
                    <span class="aqp-stat-value">{{ $products->sum('stock') }}</span>
                    <span class="aqp-stat-label">Unidades en inventario</span>
                </div>
                <div class="aqp-stat">
                    <span class="aqp-stat-value">{{ $products->where('stock', '<=', 5)->count() }}</span>
                    <span class="aqp-stat-label">Productos con stock bajo</span>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="aqp-card aqp-empty">
                    <div class="aqp-empty-icon"><x-icon name="box" class="w-8 h-8" /></div>
                    <h3>Aún no hay productos</h3>
                    <p>Crea el primer producto para comenzar a llenar la galería de Tech AQP.</p>
                    <a href="{{ route('products.create') }}" class="aqp-button aqp-button-primary">Crear producto</a>
                </div>
            @else
                <div class="aqp-table-wrap">
                    <table class="aqp-table">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Costo</th>
                                <th>Stock</th>
                                <th>Categoría</th>
                                <th>Portada</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="aqp-table-image" alt="{{ $product->name }}">
                                        @else
                                            <div class="aqp-table-image aqp-image-placeholder"><x-icon name="image" class="w-6 h-6" /></div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="aqp-table-title">{{ $product->name }}</div>
                                        <div class="aqp-table-subtitle">{{ Str::limit($product->description ?: 'Sin descripción', 55) }}</div>
                                    </td>
                                    <td class="font-extrabold text-slate-800">${{ number_format($product->cost, 2) }}</td>
                                    <td>
                                        <span class="aqp-status {{ $product->stock > 5 ? 'aqp-status-success' : ($product->stock > 0 ? 'aqp-status-warning' : 'aqp-status-danger') }}">
                                            {{ $product->stock > 0 ? $product->stock . ' unidades' : 'Agotado' }}
                                        </span>
                                    </td>
                                    <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
                                    <td>
                                        @if($product->is_featured)
                                            <span class="aqp-status aqp-status-success">
                                                <x-icon name="sparkles" class="w-3.5 h-3.5" />
                                                Destacado
                                            </span>
                                        @else
                                            <form action="{{ route('products.feature', $product) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="aqp-action-link">
                                                    <x-icon name="sparkles" class="w-4 h-4" />
                                                    Mostrar en portada
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-4">
                                            <a href="{{ route('products.edit', $product) }}" class="aqp-action-link">
                                                <x-icon name="edit" class="w-4 h-4" />
                                                Editar
                                            </a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="aqp-action-link aqp-action-danger">
                                                    <x-icon name="trash" class="w-4 h-4" />
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
