<x-public-layout
    :title="$room->title"
    :description="__('rooms.meta_description', [
        'type' => $room->type->label(),
        'district' => $room->property->district->label(),
        'rent' => $room->monthlyRentFormatted(),
    ])"
    :og-image="$room->images->first()?->url()"
>
    <article class="mx-auto max-w-6xl px-4 py-10">
        <p class="text-sm"><a href="{{ route('home') }}" class="text-brick hover:underline">{{ __('rooms.all_rooms') }}</a> / {{ $room->property->district->label() }}</p>
        <div class="mt-4 grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <div class="aspect-[4/3] overflow-hidden bg-limestone">
                    <img src="{{ $room->images->first()?->url() ?? asset('images/room-placeholder.svg') }}" alt="" class="h-full w-full object-cover">
                </div>
                @if ($room->images->count() > 1)
                    <div class="mt-3 grid grid-cols-3 gap-3">
                        @foreach ($room->images->skip(1) as $image)
                            <img src="{{ $image->url() }}" alt="" class="aspect-[4/3] w-full object-cover">
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="space-y-5 border border-ink/10 bg-white p-5 lg:col-span-2">
                <h1 class="font-serif text-4xl leading-tight">{{ $room->title }}</h1>
                <p class="text-2xl font-semibold"><x-price-pill :amount="$room->monthlyRentFormatted()" /></p>
                <p>{{ __('rooms.deposit_meta', [
                    'deposit' => $room->depositFormatted(),
                    'size' => $room->size_sqm,
                    'date' => $room->available_from->toFormattedDateString(),
                ]) }}</p>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="bg-pine/10 px-2 py-1 text-pine">{{ __('rooms.furnished') }}</span>
                    <span class="bg-pine/10 px-2 py-1 text-pine">{{ __('rooms.all_inclusive') }}</span>
                    <span class="bg-pine/10 px-2 py-1 text-pine">{{ __('rooms.no_guarantor') }}</span>
                    <x-registration-badge :show="$room->property->registration_possible" />
                    <span class="bg-limestone px-2 py-1">{{ __('rooms.english_support') }}</span>
                </div>
                @if ($room->isOccupied())
                    <p class="bg-brick/10 p-3 text-brick">{{ __('rooms.reserved') }}</p>
                @else
                    <a href="{{ route('rooms.apply', $room) }}" class="inline-flex w-full justify-center rounded-full bg-pine px-5 py-3 text-white hover:bg-pine-dark">{{ __('rooms.apply_cta') }}</a>
                @endif
            </aside>
        </div>

        <div class="mt-12 grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-6">
                <h2 class="font-serif text-3xl">{{ __('rooms.the_room') }}</h2>
                <p class="whitespace-pre-line text-ink/80">{{ $room->description }}</p>
                <ul class="flex flex-wrap gap-2">
                    @foreach ($room->amenities as $amenity)
                        <li class="border border-ink/10 px-3 py-1 text-sm">{{ $amenity->name }}</li>
                    @endforeach
                </ul>

                <h2 class="font-serif text-3xl">{{ __('rooms.video_tour') }}</h2>
                <x-video-placeholder :url="$room->video_tour_url" />
            </div>
            <div class="space-y-4">
                <h2 class="font-serif text-2xl">{{ __('rooms.where_you_live') }}</h2>
                <p>{{ $room->property->fullAddress() }}</p>
                <p class="text-sm text-ink/70">{{ $room->property->community_note }}</p>
                @if ($room->property->latitude && $room->property->longitude)
                    <iframe
                        title="{{ __('rooms.map_title') }}"
                        class="h-56 w-full border border-ink/10"
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $room->property->longitude - 0.012 }}%2C{{ $room->property->latitude - 0.008 }}%2C{{ $room->property->longitude + 0.012 }}%2C{{ $room->property->latitude + 0.008 }}&layer=mapnik&marker={{ $room->property->latitude }}%2C{{ $room->property->longitude }}"
                    ></iframe>
                @endif
            </div>
        </div>
    </article>
</x-public-layout>
