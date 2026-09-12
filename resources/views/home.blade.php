<x-public-layout>
    <section class="mx-auto max-w-6xl px-4 pb-4 pt-8 md:pt-10">
        <h1 class="max-w-3xl text-3xl font-semibold tracking-tight text-balance md:text-5xl">{{ __('catalog.hero_heading') }}</h1>
        <p class="mt-3 max-w-2xl text-base text-muted-foreground md:text-lg">{{ __('catalog.hero_lead') }}</p>
        <ul class="mt-5 flex flex-wrap gap-2">
            @foreach (trans('catalog.usps') as $usp)
                <li class="rounded-full bg-muted px-3 py-1.5 text-sm font-medium">{{ $usp['label'] }}</li>
            @endforeach
        </ul>
    </section>

    <livewire:room-index />

    <section class="mx-auto max-w-6xl px-4 py-8">
        <div class="flex flex-wrap items-end justify-between gap-4 rounded-xl bg-muted px-5 py-6">
            <div class="max-w-2xl">
                <h2 class="text-xl font-semibold">{{ __('community.home_teaser_heading') }}</h2>
                <p class="mt-2 text-muted-foreground">{{ __('community.home_teaser_copy') }}</p>
            </div>
            <a href="{{ route('community.index') }}" class="font-medium text-pine hover:underline">{{ __('community.home_teaser_cta') }}</a>
        </div>
    </section>

    @php
        $testimonials = collect(trans('catalog.testimonials'))
            ->map(fn (array $testimonial, string $key) => $testimonial + [
                'photo' => config('content.testimonial_photos.'.$key),
            ]);
    @endphp

    <section class="mx-auto max-w-6xl px-4 py-12">
        <h2 class="text-2xl font-semibold">{{ __('catalog.testimonials_heading') }}</h2>
        <x-testimonial-row class="mt-6" :testimonials="$testimonials" />
    </section>

    <section class="mx-auto max-w-3xl px-4 pb-16">
        <h2 class="text-2xl font-semibold">{{ __('catalog.faq_heading') }}</h2>
        <x-faq-accordion class="mt-6" :faqs="trans('catalog.faqs')" />
    </section>
</x-public-layout>
