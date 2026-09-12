<x-public-layout>
    <section class="border-b border-ink/10 bg-pine text-limestone-light">
        <div class="mx-auto max-w-6xl px-4 py-14 md:py-20">
            <p class="text-sm text-brass">{{ __('catalog.hero_eyebrow') }}</p>
            <h1 class="mt-3 max-w-3xl font-serif text-4xl leading-tight md:text-6xl">{{ __('catalog.hero_heading') }}</h1>
            <p class="mt-5 max-w-2xl text-lg text-limestone">{{ __('catalog.hero_lead') }}</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-4 px-4 py-8 md:grid-cols-5">
        @foreach (trans('catalog.usps') as $usp)
            <div class="border border-ink/10 bg-white p-4">
                <p class="font-semibold text-pine">{{ $usp['label'] }}</p>
                <p class="mt-2 text-sm text-ink/70">{{ $usp['copy'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="border-y border-ink/10 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-end justify-between gap-4 px-4 py-8">
            <div class="max-w-2xl">
                <h2 class="font-serif text-2xl">{{ __('community.home_teaser_heading') }}</h2>
                <p class="mt-2 text-ink/70">{{ __('community.home_teaser_copy') }}</p>
            </div>
            <a href="{{ route('community.index') }}" class="font-medium text-brick hover:underline">{{ __('community.home_teaser_cta') }}</a>
        </div>
    </section>

    <livewire:room-index />

    @php
        $testimonials = collect(trans('catalog.testimonials'))
            ->map(fn (array $testimonial, string $key) => $testimonial + [
                'photo' => config('content.testimonial_photos.'.$key),
            ]);
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-16">
        <h2 class="font-serif text-3xl">{{ __('catalog.testimonials_heading') }}</h2>
        <x-testimonial-row class="mt-8" :testimonials="$testimonials" />
        <p class="mt-4 text-xs text-ink/50">{{ __('catalog.testimonials_disclaimer') }}</p>
    </section>

    <section class="mx-auto max-w-3xl px-4 pb-16">
        <h2 class="font-serif text-3xl">{{ __('catalog.faq_heading') }}</h2>
        <x-faq-accordion class="mt-6" :faqs="trans('catalog.faqs')" />
    </section>
</x-public-layout>
