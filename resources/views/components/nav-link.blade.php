@props(['active'])

<a {{ $attributes->merge(['class' => 'aqp-nav-link ' . (($active ?? false) ? 'is-active' : '')]) }}>
    {{ $slot }}
</a>
