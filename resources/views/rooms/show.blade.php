<x-public-layout
    :title="$room->title"
    :description="__('rooms.meta_description', [
        'type' => $room->type->label(),
        'district' => $room->property->district->label(),
        'rent' => $room->monthlyRentFormatted(),
    ])"
    :og-image="$room->images->first()?->url()"
>
    @php
        $images = $room->images;
        $cover = $images->first();
        $thumbs = $images->skip(1)->take(4);
        $imageCount = $images->count();
    @endphp

    <article
        class="mx-auto max-w-6xl px-4 pb-28 pt-6 lg:pb-16"
        x-data="{
            open: false,
            index: 0,
            count: {{ $imageCount }},
            show(i) { this.index = i; this.open = true },
            next() { if (this.count) this.index = (this.index + 1) % this.count },
            prev() { if (this.count) this.index = (this.index - 1 + this.count) % this.count },
        }"
        @keydown.escape.window="open = false"
    >
        <p class="text-sm">
            <a href="{{ route('home') }}" class="font-medium text-pine hover:underline">{{ __('rooms.all_rooms') }}</a>
            <span class="text-muted-foreground"> / {{ $room->property->district->label() }}</span>
        </p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-balance md:text-4xl">{{ $room->title }}</h1>
        <p class="mt-2 text-muted-foreground">{{ $room->property->district->label() }} · {{ $room->property->street_address }}</p>

        @if ($cover)
            <div class="mt-6 grid gap-2 md:grid-cols-4 md:grid-rows-2">
                <button
                    type="button"
                    class="relative overflow-hidden rounded-xl md:col-span-2 md:row-span-2"
                    @click="show(0)"
                >
                    <img src="{{ $cover->url() }}" alt="{{ $room->title }}" class="aspect-[4/3] h-full w-full object-cover md:aspect-auto md:min-h-[22rem]">
                </button>
                @foreach ($thumbs as $thumb)
                    <button type="button" class="relative hidden overflow-hidden rounded-xl md:block" @click="show({{ $loop->iteration }})">
                        <img src="{{ $thumb->url() }}" alt="" class="h-full min-h-[10.5rem] w-full object-cover">
                    </button>
                @endforeach
            </div>
            @if ($imageCount > 1)
                <button type="button" class="mt-3 text-sm font-medium text-pine hover:underline" @click="show(0)">{{ __('rooms.show_all_photos') }}</button>
            @endif
        @else
            <div class="mt-6 overflow-hidden rounded-xl bg-muted">
                <img src="{{ asset('images/room-placeholder.svg') }}" alt="" class="aspect-[4/3] w-full object-cover">
            </div>
        @endif

        <div class="mt-10 grid gap-10 lg:grid-cols-5">
            <div class="space-y-8 lg:col-span-3">
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-muted px-2.5 py-1">{{ __('rooms.furnished') }}</span>
                    <span class="rounded-full bg-muted px-2.5 py-1">{{ __('rooms.all_inclusive') }}</span>
                    <span class="rounded-full bg-muted px-2.5 py-1">{{ __('rooms.no_guarantor') }}</span>
                    <x-registration-badge :show="$room->property->registration_possible" />
                    <span class="rounded-full bg-muted px-2.5 py-1">{{ __('rooms.english_support') }}</span>
                </div>

                <div>
                    <h2 class="text-2xl font-semibold">{{ __('rooms.the_room') }}</h2>
                    <p class="mt-3 max-w-prose whitespace-pre-line text-muted-foreground">{{ $room->description }}</p>
                </div>

                @if ($room->amenities->isNotEmpty())
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($room->amenities as $amenity)
                            <li><x-amenity-icon :amenity="$amenity" /></li>
                        @endforeach
                    </ul>
                @endif

                <div>
                    <h2 class="text-2xl font-semibold">{{ __('rooms.video_tour') }}</h2>
                    <x-video-tour class="mt-4 rounded-xl" :url="$room->video_tour_url" />
                </div>

                <div>
                    <h2 class="text-2xl font-semibold">{{ __('rooms.where_you_live') }}</h2>
                    <p class="mt-3">{{ $room->property->fullAddress() }}</p>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $room->property->community_note }}</p>
                    @if ($room->property->latitude && $room->property->longitude)
                        <iframe
                            title="{{ __('rooms.map_title') }}"
                            class="mt-4 h-56 w-full rounded-xl border border-border"
                            src="https://www.openstreetmap.org/export/embed.html?bbox={{ $room->property->longitude - 0.012 }}%2C{{ $room->property->latitude - 0.008 }}%2C{{ $room->property->longitude + 0.012 }}%2C{{ $room->property->latitude + 0.008 }}&layer=mapnik&marker={{ $room->property->latitude }}%2C{{ $room->property->longitude }}"
                        ></iframe>
                    @endif
                </div>
            </div>

            <aside class="hidden lg:col-span-2 lg:block">
                <div class="sticky top-24 rounded-xl border border-border bg-white p-5 shadow-card">
                    <p class="text-2xl font-semibold"><x-price-pill :amount="$room->monthlyRentFormatted()" /></p>
                    <p class="mt-2 text-sm text-muted-foreground">{{ __('rooms.deposit_meta', [
                        'deposit' => $room->depositFormatted(),
                        'size' => $room->size_sqm,
                        'date' => $room->available_from->isoFormat('LL'),
                    ]) }}</p>
                    @if ($room->isOccupied())
                        <p class="mt-5 rounded-lg bg-brick/10 p-3 text-sm text-brick">{{ __('rooms.reserved') }}</p>
                    @else
                        <a href="{{ route('rooms.apply', $room) }}" class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-full bg-pine px-5 font-semibold text-white hover:bg-pine-dark">{{ __('rooms.apply_cta') }}</a>
                    @endif
                </div>
            </aside>
        </div>

        <div class="fixed inset-x-0 bottom-0 z-20 border-t border-border bg-white/95 px-4 py-3 backdrop-blur lg:hidden" style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom));">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-3">
                <p class="text-sm font-semibold"><x-price-pill :amount="$room->monthlyRentFormatted()" /></p>
                @if ($room->isOccupied())
                    <span class="text-sm text-brick">{{ __('rooms.reserved') }}</span>
                @else
                    <a href="{{ route('rooms.apply', $room) }}" class="inline-flex min-h-11 items-center justify-center rounded-full bg-pine px-5 text-sm font-semibold text-white">{{ __('rooms.apply_cta') }}</a>
                @endif
            </div>
        </div>

        @if ($imageCount > 0)
            <div
                x-cloak
                x-show="open"
                class="fixed inset-0 z-50 flex items-center justify-center bg-ink/80 p-4"
                role="dialog"
                aria-modal="true"
                aria-label="{{ __('rooms.gallery_label') }}"
                @click.self="open = false"
            >
                <button type="button" class="absolute right-4 top-4 min-h-11 min-w-11 rounded-full bg-white text-foreground" @click="open = false">
                    <span class="sr-only">{{ __('rooms.close_gallery') }}</span>
                    ×
                </button>
                @if ($imageCount > 1)
                    <button type="button" class="absolute left-4 min-h-11 min-w-11 rounded-full bg-white" @click="prev">‹</button>
                    <button type="button" class="absolute right-16 min-h-11 min-w-11 rounded-full bg-white" @click="next">›</button>
                @endif
                @foreach ($images as $image)
                    <img x-show="index === {{ $loop->index }}" src="{{ $image->url() }}" alt="{{ $room->title }}" class="max-h-[85vh] max-w-full rounded-xl object-contain">
                @endforeach
            </div>
        @endif
    </article>
</x-public-layout>
