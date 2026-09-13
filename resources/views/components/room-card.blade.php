@props(['room'])

@php
    $imageAlt = $room->title.' · '.$room->property->district->label();
@endphp

<a href="{{ route('rooms.show', $room) }}" class="group flex flex-col gap-3">
    <div class="relative overflow-hidden rounded-xl bg-muted">
        <img
            src="{{ $room->coverImage?->url() ?? asset('images/room-placeholder.svg') }}"
            alt="{{ $imageAlt }}"
            class="aspect-[4/3] h-full w-full object-cover transition duration-200 group-hover:opacity-95"
        >
        <div class="absolute left-3 top-3 flex flex-wrap gap-2 text-xs font-semibold">
            <span class="rounded-full bg-white/95 px-2.5 py-1 text-foreground shadow-sm">{{ $room->type->label() }}</span>
            <span class="rounded-full bg-white/95 px-2.5 py-1 text-foreground shadow-sm">{{ $room->property->kind->label() }}</span>
        </div>
    </div>
    <div class="flex flex-1 flex-col gap-1">
        <h2 class="text-base font-semibold leading-snug text-balance group-hover:text-pine">{{ $room->title }}</h2>
        <p class="text-sm text-muted-foreground">{{ $room->property->district->label() }}</p>
        <p class="mt-1"><x-price-pill :amount="$room->monthlyRentFormatted()" /></p>
        <p class="text-sm text-muted-foreground">{{ __('catalog.available_from', ['date' => $room->available_from->isoFormat('LL')]) }}</p>
        @if ($room->property->registration_possible)
            <p class="text-xs font-medium text-pine">{{ __('catalog.registration_possible') }}</p>
        @endif
    </div>
</a>
