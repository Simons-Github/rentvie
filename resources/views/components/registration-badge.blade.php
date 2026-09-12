@props(['show' => false])

@if ($show)
    <span {{ $attributes->merge(['class' => 'rounded-full bg-muted px-2.5 py-1 text-xs font-semibold text-foreground']) }}>{{ __('catalog.registration_possible') }}</span>
@endif
