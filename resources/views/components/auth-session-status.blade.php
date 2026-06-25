@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'aqp-alert aqp-alert-success']) }}>
        <x-icon name="check" class="w-5 h-5 shrink-0" />
        <span>{{ $status }}</span>
    </div>
@endif
