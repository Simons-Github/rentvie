<footer {{ $attributes->merge(['class' => 'mt-16 border-t border-border px-4 py-10 text-sm text-muted-foreground']) }}>
    <div class="mx-auto max-w-6xl space-y-3">
        <p class="text-base font-semibold text-foreground">{{ __('nav.brand') }}</p>
        <p class="flex flex-wrap gap-x-4 gap-y-2">
            <a href="{{ route('community.index') }}" class="font-medium text-foreground hover:text-pine">{{ __('nav.community') }}</a>
            <a href="{{ route('legal.imprint') }}" class="font-medium text-foreground hover:text-pine">{{ __('nav.imprint') }}</a>
            <a href="{{ route('legal.privacy') }}" class="font-medium text-foreground hover:text-pine">{{ __('nav.privacy') }}</a>
        </p>
        <p>{{ __('nav.footer_disclaimer') }}</p>
    </div>
</footer>
