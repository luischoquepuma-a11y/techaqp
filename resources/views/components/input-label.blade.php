@props(['value'])

<label {{ $attributes->merge(['class' => 'aqp-label']) }}>
    {{ $value ?? $slot }}
</label>
