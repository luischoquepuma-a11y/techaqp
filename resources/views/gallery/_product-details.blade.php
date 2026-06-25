<x-modal name="product-details-{{ $product->id }}" maxWidth="4xl" focusable>
    <article class="aqp-product-detail">
        <button type="button"
                class="aqp-product-detail-close"
                aria-label="Cerrar detalles"
                x-on:click="$dispatch('close')">
            <x-icon name="close" class="w-5 h-5" />
        </button>

        <div class="aqp-product-detail-media">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="aqp-product-detail-placeholder">
                    <x-icon name="image" class="w-20 h-20" />
                    <span>Este producto todavía no tiene imagen</span>
                </div>
            @endif
        </div>

        <div class="aqp-product-detail-content">
            <div class="aqp-eyebrow">Detalles del producto</div>
            <div class="aqp-product-detail-category">{{ $product->category->name ?? 'Sin categoría' }}</div>
            <h2>{{ $product->name }}</h2>

            <div class="aqp-product-detail-meta">
                <strong>${{ number_format($product->cost, 2) }}</strong>
                <span class="aqp-status {{ $product->stock > 5 ? 'aqp-status-success' : ($product->stock > 0 ? 'aqp-status-warning' : 'aqp-status-danger') }}">
                    {{ $product->stock > 0 ? "{$product->stock} unidades disponibles" : 'Agotado' }}
                </span>
            </div>

            <div class="aqp-product-detail-description">
                <h3>Descripción</h3>
                <p>{!! nl2br(e($product->description ?: 'No se ha registrado una descripción para este producto.')) !!}</p>
            </div>

            @if(Auth::user()->isAdmin())
                <div class="aqp-product-admin-data">
                    <div>
                        <span>ID del producto</span>
                        <strong>#{{ $product->id }}</strong>
                    </div>
                    <div>
                        <span>Inventario</span>
                        <strong>{{ $product->stock }} unidades</strong>
                    </div>
                    <div>
                        <span>Última actualización</span>
                        <strong>{{ $product->updated_at?->format('d/m/Y H:i') ?? 'Sin registro' }}</strong>
                    </div>
                </div>

                <div class="aqp-product-detail-actions">
                    <button type="button" class="aqp-button aqp-button-secondary" x-on:click="$dispatch('close')">Cerrar</button>
                    <a href="{{ route('products.edit', $product) }}" class="aqp-button aqp-button-primary">
                        <x-icon name="edit" class="w-4 h-4" />
                        Editar producto
                    </a>
                </div>
            @else
                <div class="aqp-product-detail-purchase">
                    <div>
                        <span>Compra individual</span>
                        <strong>Se agregará 1 unidad al carrito</strong>
                    </div>

                    <form action="{{ route('cart.add') }}"
                          method="POST"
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
                </div>
            @endif
        </div>
    </article>
</x-modal>
