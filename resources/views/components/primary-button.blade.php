<button {{ $attributes->merge(['type' => 'submit', 'class' => 'aqp-button aqp-button-primary']) }}>
    {{ $slot }}
</button>
