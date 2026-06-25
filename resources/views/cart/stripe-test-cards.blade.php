@php
    $testCards = [
        ['brand' => 'Visa', 'number' => '4242 4242 4242 4242', 'result' => 'Pago aprobado', 'type' => 'success'],
        ['brand' => 'Mastercard', 'number' => '5555 5555 5555 4444', 'result' => 'Pago aprobado', 'type' => 'success'],
        ['brand' => 'American Express', 'number' => '3782 822463 10005', 'result' => 'Pago aprobado', 'type' => 'success'],
        ['brand' => 'Visa', 'number' => '4000 0000 0000 0002', 'result' => 'Tarjeta rechazada', 'type' => 'danger'],
        ['brand' => 'Visa', 'number' => '4000 0000 0000 9995', 'result' => 'Fondos insuficientes', 'type' => 'warning'],
        ['brand' => 'Visa', 'number' => '4000 0000 0000 0127', 'result' => 'CVC incorrecto', 'type' => 'warning'],
    ];
@endphp

<x-modal name="stripe-test-cards" maxWidth="2xl" focusable>
    <div class="aqp-stripe-test-modal">
        <header class="aqp-stripe-test-header">
            <div class="aqp-empty-icon !w-12 !h-12 !m-0 !rounded-xl">
                <x-icon name="credit-card" class="w-7 h-7" />
            </div>
            <div>
                <div class="aqp-eyebrow">Stripe Sandbox</div>
                <h2>Elige una tarjeta de prueba</h2>
                <p>Usa estos datos en la página segura de Stripe. No utilices una tarjeta real.</p>
            </div>
        </header>

        <div class="aqp-test-card-grid">
            @foreach($testCards as $card)
                <div class="aqp-test-card" x-data="{ copied: false }">
                    <div class="aqp-test-card-top">
                        <strong>{{ $card['brand'] }}</strong>
                        <span class="aqp-test-result aqp-test-result-{{ $card['type'] }}">{{ $card['result'] }}</span>
                    </div>
                    <button type="button"
                            class="aqp-test-number"
                            title="Copiar número"
                            x-on:click="navigator.clipboard.writeText('{{ str_replace(' ', '', $card['number']) }}'); copied = true; setTimeout(() => copied = false, 1600)">
                        <code>{{ $card['number'] }}</code>
                        <span x-text="copied ? 'Copiado' : 'Copiar'"></span>
                    </button>
                </div>
            @endforeach
        </div>

        <div class="aqp-test-details">
            <div>
                <span>Vencimiento</span>
                <strong>12 / 34</strong>
            </div>
            <div>
                <span>CVC</span>
                <strong>123</strong>
            </div>
            <div>
                <span>Nombre y dirección</span>
                <strong>Cualquier valor</strong>
            </div>
        </div>

        <div class="aqp-alert aqp-alert-info !mb-0">
            <x-icon name="info" class="w-5 h-5 shrink-0" />
            <span>Para American Express usa cuatro dígitos de CVC, por ejemplo <strong>1234</strong>. La fecha debe ser futura.</span>
        </div>

        <footer class="aqp-stripe-test-actions">
            <button type="button" class="aqp-button aqp-button-secondary" x-on:click="$dispatch('close')">Cancelar</button>
            <form action="{{ route('cart.checkout') }}" method="POST" data-no-preserve-scroll>
                @csrf
                <button type="submit" class="aqp-button aqp-button-success">
                    Continuar a Stripe
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </button>
            </form>
        </footer>
    </div>
</x-modal>
