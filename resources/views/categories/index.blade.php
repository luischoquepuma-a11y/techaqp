<x-app-layout>
    <x-slot name="title">Categorías</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Administración</div>
            <h1 class="aqp-page-title">Categorías</h1>
            <p class="aqp-page-subtitle">Organiza el catálogo y consulta cuántos productos contiene cada grupo.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="aqp-button aqp-button-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Nueva categoría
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

            @if($categories->isEmpty())
                <div class="aqp-card aqp-empty">
                    <div class="aqp-empty-icon"><x-icon name="category" class="w-8 h-8" /></div>
                    <h3>Aún no hay categorías</h3>
                    <p>Crea una categoría antes de registrar productos en el catálogo.</p>
                    <a href="{{ route('categories.create') }}" class="aqp-button aqp-button-primary">Crear categoría</a>
                </div>
            @else
                <div class="aqp-table-wrap">
                    <table class="aqp-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Descripción</th>
                                <th>Productos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="aqp-table-image aqp-image-placeholder">
                                                <x-icon name="category" class="w-6 h-6" />
                                            </div>
                                            <span class="aqp-table-title">{{ $category->name }}</span>
                                        </div>
                                    </td>
                                    <td><code class="px-2 py-1 rounded-md bg-slate-100 text-[.68rem] text-slate-600">{{ $category->slug }}</code></td>
                                    <td>{{ Str::limit($category->description ?: 'Sin descripción', 70) }}</td>
                                    <td>
                                        <span class="aqp-status aqp-status-success">{{ $category->products->count() }} productos</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-4">
                                            <a href="{{ route('categories.edit', $category) }}" class="aqp-action-link">
                                                <x-icon name="edit" class="w-4 h-4" />
                                                Editar
                                            </a>
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('¿Eliminar esta categoría? Esta acción no se puede deshacer.')">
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
