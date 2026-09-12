<x-public-layout :title="__('community.meta_title')" :description="__('community.meta_description')">
    <section class="border-b border-ink/10 bg-pine text-limestone-light">
        <div class="mx-auto max-w-6xl px-4 py-14 md:py-20">
            <p class="text-sm text-brass">{{ __('community.hero_eyebrow') }}</p>
            <h1 class="mt-3 max-w-3xl font-serif text-4xl leading-tight md:text-6xl">{{ __('community.hero_heading') }}</h1>
            <p class="mt-5 max-w-2xl text-lg text-limestone">{{ __('community.hero_lead') }}</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-4 px-4 py-10 md:grid-cols-3">
        @foreach (trans('community.beats') as $beat)
            <div class="border-t-2 border-brick bg-white p-5">
                <p class="font-semibold text-pine">{{ $beat['label'] }}</p>
                <p class="mt-2 text-sm text-ink/70">{{ $beat['copy'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-16">
        @if (session('status'))
            <p class="mb-6 border border-pine/20 bg-pine/10 px-4 py-3 text-pine">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="mb-6 border border-brick/20 bg-brick/10 px-4 py-3 text-brick">{{ session('error') }}</p>
        @endif

        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="font-serif text-3xl">{{ __('community.upcoming_heading') }}</h2>
            <p class="max-w-md text-sm text-ink/70">{{ __('community.upcoming_lead') }}</p>
        </div>

        <ol class="mt-8 divide-y divide-ink/10 border-y border-ink/10">
            @forelse ($events as $event)
                <li class="grid gap-4 py-6 md:grid-cols-[10rem_1fr_auto] md:items-start">
                    <time datetime="{{ $event->starts_at->toIso8601String() }}" class="text-sm font-semibold text-pine">
                        {{ $event->startsAtFormatted() }}
                    </time>
                    <div>
                        <p class="text-sm text-brick">{{ $event->kind->label() }}</p>
                        <h3 class="mt-1 font-serif text-2xl">{{ $event->title }}</h3>
                        <p class="mt-2 text-ink/80">{{ $event->description }}</p>
                        <p class="mt-2 text-sm text-ink/60">{{ $event->location }}</p>
                        @if ($event->residents_only)
                            <p class="mt-2 text-sm font-medium text-pine">{{ __('community.residents_only') }}</p>
                        @endif
                        @if ($event->capacity)
                            <p class="mt-1 text-sm text-ink/60">{{ __('community.spots', [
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
                <li class="py-10 text-ink/70">{{ __('community.empty') }}</li>
            @endforelse
        </ol>

        @if ($pastEvents->isNotEmpty())
            <h2 class="mt-16 font-serif text-2xl">{{ __('community.past_heading') }}</h2>
            <ul class="mt-4 space-y-3 text-sm text-ink/60">
                @foreach ($pastEvents as $event)
                    <li>
                        <span class="font-medium text-ink/80">{{ $event->title }}</span>
                        — {{ $event->startsAtFormatted() }}
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-12 border border-ink/10 bg-white p-5">
            {{ __('community.cta_copy') }}
            <a href="{{ route('home') }}" class="ml-1 font-medium text-brick hover:underline">{{ __('community.cta_rooms') }}</a>
        </p>
    </section>
</x-public-layout>
