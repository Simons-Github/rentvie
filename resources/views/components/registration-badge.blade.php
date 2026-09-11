@props(['show' => false])

@if ($show)
    <span {{ $attributes->merge(['class' => 'bg-brass/20 px-2 py-1']) }}>{{ __('catalog.registration_possible') }}</span>
@endif
