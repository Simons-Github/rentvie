@props(['room'])

<a href="{{ route('rooms.show', $room) }}" class="group flex flex-col overflow-hidden border border-ink/10 bg-white">
    <div class="aspect-[4/3] overflow-hidden bg-limestone">
        <img src="{{ $room->coverImage?->url() ?? asset('images/room-placeholder.svg') }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
    </div>
    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <span class="bg-pine/10 px-2 py-1 text-pine">{{ $room->type->label() }}</span>
            <span class="bg-limestone px-2 py-1">{{ $room->property->kind->label() }}</span>
            <x-registration-badge :show="$room->property->registration_possible" />
        </div>
        <h2 class="font-serif text-2xl leading-tight group-hover:text-brick">{{ $room->title }}</h2>
        <p class="text-sm text-ink/70">{{ $room->property->district->label() }} · {{ $room->property->street_address }}</p>
        <p class="mt-auto"><x-price-pill :amount="$room->monthlyRentFormatted()" /></p>
        <p class="text-sm">{{ __('catalog.available_from', ['date' => $room->available_from->toFormattedDateString()]) }}</p>
    </div>
</a>
