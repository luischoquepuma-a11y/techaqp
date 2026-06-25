<x-app-layout>
    <x-slot name="title">Compra completada</x-slot>

    <div class="aqp-page">
        <div class="aqp-container max-w-4xl">
            <section class="aqp-card overflow-hidden">
                <div class="px-6 py-10 sm:px-10 text-center bg-gradient-to-br from-emerald-50 via-white to-blue-50 border-b border-slate-100">
                    <div class="aqp-empty-icon !bg-emerald-100 !text-emerald-700">
                        <x-icon name="check" class="w-9 h-9" />
                    </div>
                    <div class="aqp-eyebrow justify-center">Pago confirmado</div>
                    <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-[-.05em] text-slate-900">¡Compra completada!</h1>
                    <p class="mt-3 text-sm text-slate-500">
                        Gracias por tu compra, <strong class="text-slate-800">{{ $order->user->name }}</strong>.
                        Tu pedido fue procesado correctamente.
                    </p>
                </div>

                <div class="aqp-card-body">
                    <div class="aqp-stat-grid">
                        <div class="aqp-stat">
                            <span class="aqp-stat-value">#{{ $order->id }}</span>
                            <span class="aqp-stat-label">Número de orden</span>
                        </div>
                        <div class="aqp-stat">
                            <span class="aqp-stat-value">${{ number_format($order->total, 2) }}</span>
                            <span class="aqp-stat-label">Total pagado</span>
                        </div>
                        <div class="aqp-stat">
                            <span class="aqp-stat-value text-emerald-600">Completada</span>
                            <span class="aqp-stat-label">Estado de la compra</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h2 class="aqp-section-title">Productos comprados</h2>
                        <div class="mt-3 divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between gap-4 px-4 py-3 bg-white">
                                    <div>
                                        <div class="text-sm font-extrabold text-slate-800">{{ $item->product->name }}</div>
                                        <div class="mt-1 text-xs text-slate-500">Cantidad: {{ $item->quantity }}</div>
                                    </div>
                                    <strong class="text-sm text-slate-800">${{ number_format($item->price * $item->quantity, 2) }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs leading-relaxed text-slate-500">La confirmación se asocia a {{ $order->user->email }}.</p>
                        <a href="{{ route('gallery.index') }}" class="aqp-button aqp-button-primary">
                            Seguir comprando
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
