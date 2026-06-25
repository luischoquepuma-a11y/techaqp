<x-app-layout>
    <x-slot name="title">Carrito</x-slot>
    <x-slot name="header">
        <div>
            <div class="aqp-eyebrow">Tu selección</div>
            <h1 class="aqp-page-title">Carrito de compras</h1>
            <p class="aqp-page-subtitle">Revisa cantidades, elimina productos o continúa al pago seguro.</p>
        </div>
        <a href="{{ route('gallery.index') }}" class="aqp-button aqp-button-secondary">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Seguir comprando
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

            @if(session('error'))
                <div class="aqp-alert aqp-alert-error">
                    <x-icon name="alert" class="w-5 h-5 shrink-0" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($cartItems->isEmpty())
                <div class="aqp-card aqp-empty">
                    <div class="aqp-empty-icon"><x-icon name="cart" class="w-8 h-8" /></div>
                    <h3>Tu carrito está vacío</h3>
                    <p>Explora el catálogo y agrega los productos que quieras comprar. Aquí podrás modificar sus cantidades antes de pagar.</p>
                    <a href="{{ route('gallery.index') }}" class="aqp-button aqp-button-primary">
                        Ir a la tienda
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            @else
                <div class="aqp-cart-layout">
                    <section class="aqp-table-wrap" aria-label="Productos del carrito">
                        <table class="aqp-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr>
                                        <td>
                                            <div class="aqp-cart-product">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                         class="aqp-table-image"
                                                         alt="{{ $item->product->name }}">
                                                @else
                                                    <div class="aqp-table-image aqp-image-placeholder">
                                                        <x-icon name="image" class="w-6 h-6" />
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="aqp-table-title">{{ $item->product->name }}</div>
                                                    <div class="aqp-table-subtitle">{{ $item->product->category->name ?? 'Sin categoría' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="font-extrabold text-slate-800">${{ number_format($item->product->cost, 2) }}</td>
                                        <td>
                                            <div class="aqp-quantity">
                                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                                    <button type="submit" @disabled($item->quantity <= 1) aria-label="Reducir cantidad">
                                                        <x-icon name="minus" class="w-4 h-4" />
                                                    </button>
                                                </form>

                                                <span class="aqp-quantity-value">{{ $item->quantity }}</span>

                                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ min($item->product->stock, $item->quantity + 1) }}">
                                                    <button type="submit" @disabled($item->quantity >= $item->product->stock) aria-label="Aumentar cantidad">
                                                        <x-icon name="plus" class="w-4 h-4" />
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="aqp-table-subtitle mt-2">Máximo disponible: {{ $item->product->stock }}</div>
                                        </td>
                                        <td class="font-extrabold text-slate-800">${{ number_format($item->product->cost * $item->quantity, 2) }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $item) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto del carrito?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="aqp-action-link aqp-action-danger" type="submit">
                                                    <x-icon name="trash" class="w-4 h-4" />
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>

                    <aside class="aqp-card aqp-order-summary">
                        <div class="aqp-card-header">
                            <div>
                                <h2 class="aqp-section-title">Resumen del pedido</h2>
                                <p class="aqp-section-copy">{{ $cartItems->sum('quantity') }} unidades en tu carrito</p>
                            </div>
                            <x-icon name="cart" class="w-6 h-6 text-blue-600" />
                        </div>
                        <div class="aqp-card-body">
                            <div class="aqp-summary-line">
                                <span>Subtotal</span>
                                <strong class="text-slate-800">${{ number_format($total, 2) }}</strong>
                            </div>
                            <div class="aqp-summary-line">
                                <span>Procesamiento</span>
                                <strong class="text-emerald-600">Incluido</strong>
                            </div>
                            <div class="aqp-summary-total">
                                <span>Total</span>
                                <strong>${{ number_format($total, 2) }}</strong>
                            </div>

                            @if($stripeTestMode)
                                <button type="button"
                                        class="aqp-button aqp-button-success w-full"
                                        x-data=""
                                        x-on:click="$dispatch('open-modal', 'stripe-test-cards')">
                                    <x-icon name="credit-card" class="w-5 h-5" />
                                    Pagar con Stripe
                                </button>
                                <div class="aqp-test-mode-badge">
                                    <span></span>
                                    Stripe en modo de pruebas
                                </div>
                            @else
                                <form action="{{ route('cart.checkout') }}" method="POST" data-no-preserve-scroll>
                                    @csrf
                                    <button type="submit" class="aqp-button aqp-button-success w-full">
                                        <x-icon name="credit-card" class="w-5 h-5" />
                                        Pagar con Stripe
                                    </button>
                                </form>
                            @endif

                            <div class="mt-4 flex items-start gap-2 text-[.65rem] leading-relaxed text-slate-500">
                                <x-icon name="shield" class="w-4 h-4 shrink-0 text-emerald-600" />
                                <span>El pago se procesa de forma segura mediante Stripe. Tech AQP no almacena los datos de tu tarjeta.</span>
                            </div>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </div>

    @if(!$cartItems->isEmpty() && $stripeTestMode)
        @include('cart.stripe-test-cards')
    @endif
</x-app-layout>
