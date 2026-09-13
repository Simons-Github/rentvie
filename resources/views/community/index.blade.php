<x-public-layout :title="__('community.meta_title')" :description="__('community.meta_description')">
    <section class="mx-auto max-w-6xl px-4 pb-6 pt-10">
        <h1 class="max-w-3xl text-3xl font-semibold tracking-tight text-balance md:text-5xl">{{ __('community.hero_heading') }}</h1>
        <p class="mt-4 max-w-2xl text-lg text-muted-foreground">{{ __('community.hero_lead') }}</p>
        <ul class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach (trans('community.beats') as $beat)
                <li>
                    <p class="font-semibold">{{ $beat['label'] }}</p>
                    <p class="mt-2 text-sm text-muted-foreground">{{ $beat['copy'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-16">
        @if (session('status'))
            <p class="mb-6 rounded-xl bg-pine/10 px-4 py-3 text-pine">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="mb-6 rounded-xl bg-brick/10 px-4 py-3 text-brick">{{ session('error') }}</p>
        @endif

        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="text-2xl font-semibold">{{ __('community.upcoming_heading') }}</h2>
            <p class="max-w-md text-sm text-muted-foreground">{{ __('community.upcoming_lead') }}</p>
        </div>

        <ol class="mt-8 divide-y divide-border border-y border-border">
            @forelse ($events as $event)
                <li class="grid gap-4 py-6 md:grid-cols-[10rem_1fr_auto] md:items-start">
                    <time datetime="{{ $event->starts_at->toIso8601String() }}" class="text-sm font-semibold text-pine">
                        {{ $event->startsAtFormatted() }}
                    </time>
                    <div>
                        <p class="text-sm text-muted-foreground">{{ $event->kind->label() }}</p>
                        <h3 class="mt-1 text-xl font-semibold">{{ $event->title }}</h3>
                        <p class="mt-2 text-muted-foreground">{{ $event->description }}</p>
                        <p class="mt-2 text-sm text-muted-foreground">{{ $event->location }}</p>
                        @if ($event->residents_only)
                            <p class="mt-2 text-sm font-medium">{{ __('community.residents_only') }}</p>
                        @endif
                        @if ($event->capacity)
                            <p class="mt-1 text-sm text-muted-foreground">{{ __('community.spots', [
                                'going' => $event->rsvps_count,
                                'capacity' => $event->capacity,
                            ]) }}</p>
                        @endif
                    </div>
                    <div class="md:justify-self-end">
                        @include('community.partials.rsvp', ['event' => $event, 'isResident' => $isResident])
                    </div>
                </li>
            @empty
                <li class="py-10 text-muted-foreground">{{ __('community.empty') }}</li>
            @endforelse
        </ol>

        @if ($pastEvents->isNotEmpty())
            <h2 class="mt-16 text-xl font-semibold">{{ __('community.past_heading') }}</h2>
            <ul class="mt-4 space-y-3 text-sm text-muted-foreground">
                @foreach ($pastEvents as $event)
                    <li>
                        <span class="font-medium text-foreground">{{ $event->title }}</span>
                        — {{ $event->startsAtFormatted() }}
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-12 rounded-xl bg-muted px-5 py-5">
            {{ __('community.cta_copy') }}
            <a href="{{ route('home') }}" class="ml-1 font-medium text-pine hover:underline">{{ __('community.cta_rooms') }}</a>
        </p>
    </section>
</x-public-layout>
