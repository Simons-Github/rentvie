@props(['show' => false])

@if ($show)
    <span {{ $attributes->merge(['class' => 'bg-brass/20 px-2 py-1']) }}>Registration possible</span>
@endif
