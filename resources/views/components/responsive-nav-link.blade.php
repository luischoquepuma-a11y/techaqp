@props(['active'])

<a {{ $attributes->merge(['class' => 'aqp-mobile-link ' . (($active ?? false) ? 'is-active' : '')]) }}>
    {{ $slot }}
</a>
