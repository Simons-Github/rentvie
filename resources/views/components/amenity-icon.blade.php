@props(['amenity'])

@php
    $path = match ($amenity->slug) {
        'furnished' => 'M3 7.5A1.5 1.5 0 0 1 4.5 6h15A1.5 1.5 0 0 1 21 7.5V18a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18V7.5ZM6 10h12M6 14h6',
        'wi-fi' => 'M4.5 9.5a12 12 0 0 1 15 0M7 13a7.5 7.5 0 0 1 10 0M12 17.25h.01',
        'heating-included' => 'M12 3v12m0 0a3 3 0 1 0 3 3 3 3 0 0 0-3-3Zm0-8 3 3m-3-3-3 3',
        'washing-machine' => 'M6 4h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm3 3h.01M12 16a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z',
        'desk' => 'M4 8h16v10H4V8Zm0 0V5m16 3V5M8 12h8',
        'wardrobe' => 'M5 4h14v16H5V4Zm7 0v16M8 8h.01M16 8h.01',
        'shared-kitchen' => 'M4 10h16v9H4v-9Zm2-5h3v5H6V5Zm9 0h3v5h-3V5Z',
        'bike-storage' => 'M6.5 17.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm11 0a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM9 15l3-7h4l2 7',
        default => 'M5 12h14',
    };
@endphp

<span class="inline-flex items-center gap-2 rounded-full border border-border px-3 py-1.5 text-sm">
    <svg class="h-4 w-4 shrink-0 text-pine" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
    </svg>
    {{ $amenity->label() }}
</span>
