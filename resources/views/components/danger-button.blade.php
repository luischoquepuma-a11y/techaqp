<button {{ $attributes->merge(['type' => 'submit', 'class' => 'aqp-button aqp-button-danger']) }}>
    {{ $slot }}
</button>
