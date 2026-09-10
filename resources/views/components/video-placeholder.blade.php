@props(['url' => null])

<div {{ $attributes->merge(['class' => 'aspect-video overflow-hidden border border-ink/10 bg-ink/5']) }}>
    @if ($url)
        <iframe title="Video tour placeholder" src="{{ $url }}" class="h-full w-full" allowfullscreen></iframe>
    @else
        <div class="flex h-full items-center justify-center text-ink/60">Video tour coming soon</div>
    @endif
</div>
