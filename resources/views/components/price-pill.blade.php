@props(['amount'])

<span {{ $attributes->merge(['class' => 'tabular-nums']) }}>
    <span class="text-base font-semibold">{{ $amount }}</span>
    <span class="text-sm font-normal text-muted-foreground">{{ __('catalog.price_suffix') }}</span>
</span>
