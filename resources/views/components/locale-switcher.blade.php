<nav {{ $attributes->merge(['class' => 'flex items-center gap-2 text-sm font-medium', 'aria-label' => __('nav.language')]) }}>
    @foreach (config('app.available_locales') as $locale)
        @if (! $loop->first)
            <span class="text-border" aria-hidden="true">|</span>
        @endif
        <a
            href="{{ route('locale.switch', $locale) }}"
            @class([
                'uppercase tracking-wide hover:text-pine',
                'font-semibold text-pine' => app()->getLocale() === $locale,
                'text-muted-foreground' => app()->getLocale() !== $locale,
            ])
            @if (app()->getLocale() === $locale) aria-current="true" @endif
        >{{ $locale }}</a>
    @endforeach
</nav>
