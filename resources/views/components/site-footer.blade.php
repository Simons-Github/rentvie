<footer {{ $attributes->merge(['class' => 'mt-16 border-t border-border px-4 py-10 text-sm text-muted-foreground']) }}>
    <div class="mx-auto max-w-6xl space-y-3">
        <p class="text-base font-semibold text-foreground">{{ __('nav.brand') }}</p>
        <p>
            <a href="{{ route('community.index') }}" class="font-medium text-foreground hover:text-pine">{{ __('nav.community') }}</a>
        </p>
        <p>{{ __('nav.footer_disclaimer') }}</p>
    </div>
</footer>
