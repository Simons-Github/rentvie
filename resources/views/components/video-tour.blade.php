@props(['url' => null])

@php
    $embedSrc = \App\Support\VideoTourUrl::embedSrc($url);
@endphp

<div {{ $attributes->merge(['class' => 'aspect-video overflow-hidden rounded-xl border border-border bg-muted']) }}>
    @if ($embedSrc)
        <iframe
            title="{{ __('rooms.video_iframe_title') }}"
            src="{{ $embedSrc }}"
            class="h-full w-full"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
            referrerpolicy="strict-origin-when-cross-origin"
        ></iframe>
    @else
        <div class="flex h-full items-center justify-center text-muted-foreground">{{ __('rooms.video_coming_soon') }}</div>
    @endif
</div>
