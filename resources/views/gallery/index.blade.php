<x-app-layout>
    <x-slot name="title">Tienda</x-slot>

    <div class="aqp-page">
        <div class="aqp-container">
            @if(session('success'))
                <div class="aqp-alert aqp-alert-success">
                    <x-icon name="check" class="w-5 h-5 shrink-0" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="aqp-alert aqp-alert-error">
                    <x-icon name="alert" class="w-5 h-5 shrink-0" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <section class="aqp-store-hero">
                <div class="aqp-store-copy">
                    <div class="aqp-eyebrow">Tecnología para avanzar</div>
                    <h1>Tu próximo equipo está <span>más cerca.</span></h1>
                    <p>
                        @if(Auth::user()->isAdmin())
                            Consulta el catálogo publicado y accede rápidamente a la edición de productos, precios e inventario.
                        @else
                            Explora equipos seleccionados para trabajar, crear y disfrutar mejor. Consulta el stock real y agrega tus productos al carrito en segundos.
                        @endif
                    </p>
                    <div class="aqp-store-stats">
                        <div class="aqp-store-stat">
                            <strong>{{ $products->total() }}</strong>
                            <span>{{ $products->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}</span>
                        </div>
                        <div class="aqp-store-stat">
                            <strong>{{ $categories->count() }}</strong>
                            <span>categorías disponibles</span>
                        </div>
                        <div class="aqp-store-stat">
                            @if(Auth::user()->isAdmin())
                                <strong>Admin</strong>
                                <span>gestión directa del catálogo</span>
                            @else
                                <strong>Seguro</strong>
                                <span>pago procesado por Stripe</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="aqp-store-visual" aria-hidden="true">
                    <div class="aqp-store-orbit"></div>
                    <div class="aqp-store-device">
                        @if($featuredProduct?->image)
                            <img src="{{ asset('storage/' . $featuredProduct->image) }}" alt="">
                        @else
                            <x-icon name="box" class="w-20 h-20" />
                        @endif
                    </div>
                    @if($featuredProduct)
                        <div class="aqp-store-floating">
                            <small>Disponible en catálogo</small>
                            <strong>{{ $featuredProduct->name }}</strong>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-sm font-extrabold text-blue-600">${{ number_format($featuredProduct->cost, 2) }}</span>
                                <span class="aqp-status {{ $featuredProduct->stock > 0 ? 'aqp-status-success' : 'aqp-status-danger' }}">
                                    {{ $featuredProduct->stock > 0 ? 'En stock' : 'Agotado' }}
                                </span>
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            <form method="GET" action="{{ route('gallery.index') }}" id="filter-form" class="aqp-store-filter">
                <label class="aqp-filter-field">
                    <x-icon name="search" class="w-5 h-5 shrink-0" />
                    <input type="search" name="search" placeholder="¿Qué tecnología estás buscando?" value="{{ request('search') }}">
                </label>

                <label class="aqp-filter-field">
                    <x-icon name="category" class="w-5 h-5 shrink-0" />
                    <select name="category_id" aria-label="Filtrar por categoría" onchange="this.form.submit()">
                        <option value="">Todas las categorías</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="aqp-filter-field">
                    <x-icon name="category" class="w-5 h-5 shrink-0" />
                    <select name="order" aria-label="Ordenar productos" onchange="this.form.submit()">
                        <option value="">Más recientes</option>
                        <option value="name_asc" @selected(request('order') === 'name_asc')>Nombre A–Z</option>
                        <option value="name_desc" @selected(request('order') === 'name_desc')>Nombre Z–A</option>
                        <option value="cost_asc" @selected(request('order') === 'cost_asc')>Menor precio</option>
                        <option value="cost_desc" @selected(request('order') === 'cost_desc')>Mayor precio</option>
                    </select>
                </label>

                <button type="submit" class="aqp-button aqp-button-dark">
                    <x-icon name="search" class="w-4 h-4" />
                    Buscar
                </button>

                <a href="{{ route('gallery.index') }}" class="aqp-button aqp-button-secondary">Limpiar</a>
            </form>

            <nav class="aqp-category-chips" aria-label="Categorías">
                <a href="{{ route('gallery.index', array_filter(['search' => request('search'), 'order' => request('order')])) }}"
                   class="aqp-category-chip {{ request('category_id') ? '' : 'is-active' }}">
                    Todo · {{ \App\Models\Product::count() }}
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('gallery.index', array_filter(['search' => request('search'), 'order' => request('order'), 'category_id' => $category->id])) }}"
                       class="aqp-category-chip {{ (string) request('category_id') === (string) $category->id ? 'is-active' : '' }}">
                        {{ $category->name }} · {{ $category->products()->count() }}
                    </a>
                @endforeach
            </nav>

            <div class="aqp-catalog-heading">
                <div>
                    <h2>Explora el catálogo</h2>
                    <p>
                        @if(request('search'))
                            Resultados para “{{ request('search') }}”
                        @else
                            Productos elegidos para acompañar tus mejores ideas.
                        @endif
                    </p>
                </div>
                <span class="text-xs font-bold text-slate-500">
                    Mostrando {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} de {{ $products->total() }}
                </span>
            </div>

            <div class="aqp-product-grid">
                @forelse($products as $product)
                    <article class="aqp-product-card">
                        <div class="aqp-product-media">
                            <button type="button"
                                    class="aqp-product-open"
                                    aria-label="Ver detalles de {{ $product->name }}"
                                    x-data=""
                                    x-on:click="$dispatch('open-modal', 'product-details-{{ $product->id }}')">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <span class="aqp-product-placeholder">
                                        <x-icon name="image" class="w-14 h-14" />
                                        <span class="sr-only">Sin imagen</span>
                                    </span>
                                @endif
                                <span class="aqp-product-open-label">
                                    <x-icon name="search" class="w-4 h-4" />
                                    Ver detalles
                                </span>
                            </button>

                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('products.edit', $product) }}" class="aqp-product-edit" aria-label="Editar {{ $product->name }}">
                                    <x-icon name="edit" class="w-4 h-4" />
                                </a>
                            @endif
                        </div>

                        <div class="aqp-product-body">
                            <div class="aqp-product-category">{{ $product->category->name ?? 'Sin categoría' }}</div>
                            <h3>
                                <button type="button"
                                        class="aqp-product-title-button"
                                        x-data=""
                                        x-on:click="$dispatch('open-modal', 'product-details-{{ $product->id }}')">
                                    {{ $product->name }}
                                </button>
                            </h3>
                            <p class="aqp-product-description">
                                {{ $product->description ? Str::limit($product->description, 86) : 'Producto tecnológico disponible en Tech AQP.' }}
                            </p>

                            <div class="aqp-product-meta">
                                <span class="aqp-product-price">${{ number_format($product->cost, 2) }}</span>
                                <span class="aqp-status {{ $product->stock > 5 ? 'aqp-status-success' : ($product->stock > 0 ? 'aqp-status-warning' : 'aqp-status-danger') }}">
                                    {{ $product->stock > 0 ? "Stock: {$product->stock}" : 'Agotado' }}
                                </span>
                            </div>

                            <div class="aqp-product-actions">
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('products.edit', $product) }}" class="aqp-button aqp-button-secondary">
                                        <x-icon name="edit" class="w-4 h-4" />
                                        Editar producto
                                    </a>
                                @else
                                    <form action="{{ route('cart.add') }}"
                                          method="POST"
                                          class="w-full"
                                          x-data="{ submitting: false }"
                                          x-on:submit="if (submitting) { $event.preventDefault() } else { submitting = true }">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                                @disabled($product->stock < 1)
                                                x-bind:disabled="submitting || {{ $product->stock < 1 ? 'true' : 'false' }}"
                                                class="aqp-button {{ $product->stock > 0 ? 'aqp-button-primary' : 'aqp-button-secondary is-disabled' }}">
                                            <x-icon name="cart" class="w-4 h-4" />
                                            <span x-text="submitting ? 'Agregando...' : '{{ $product->stock > 0 ? 'Agregar al carrito' : 'Sin stock' }}'"></span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>

                    @include('gallery._product-details', ['product' => $product])
                @empty
                    <div class="aqp-card aqp-empty col-span-full">
                        <div class="aqp-empty-icon"><x-icon name="search" class="w-8 h-8" /></div>
                        <h3>No encontramos productos</h3>
                        <p>Prueba con otro término de búsqueda o elimina los filtros activos para ver el catálogo completo.</p>
                        <a href="{{ route('gallery.index') }}" class="aqp-button aqp-button-primary">Ver todos los productos</a>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="aqp-pagination mt-8">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
