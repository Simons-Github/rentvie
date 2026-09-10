@props(['amount'])

<span {{ $attributes->merge(['class' => 'text-lg font-semibold']) }}>
    {{ $amount }} <span class="text-sm font-normal text-ink/60">/ month, all-inclusive</span>
</span>
