@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border-border text-foreground shadow-none focus:border-pine focus:ring-pine']) }}>
