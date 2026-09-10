<x-public-layout>
    <section class="border-b border-ink/10 bg-pine text-limestone-light">
        <div class="mx-auto max-w-6xl px-4 py-14 md:py-20">
            <p class="text-sm text-brass">Vienna coliving</p>
            <h1 class="mt-3 max-w-3xl font-serif text-4xl leading-tight md:text-6xl">Fully furnished WG rooms in Vienna — move in within days.</h1>
            <p class="mt-5 max-w-2xl text-lg text-limestone">All-inclusive rent, no Austrian guarantor, Meldezettel on most listings, and English-speaking support for students and newcomers.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-4 px-4 py-8 md:grid-cols-5">
        @foreach (config('content.usps') as $usp)
            <div class="border border-ink/10 bg-white p-4">
                <p class="font-semibold text-pine">{{ $usp['label'] }}</p>
                <p class="mt-2 text-sm text-ink/70">{{ $usp['copy'] }}</p>
            </div>
        @endforeach
    </section>

    <livewire:room-index />

    <section class="mx-auto max-w-6xl px-4 py-16">
        <h2 class="font-serif text-3xl">What residents say</h2>
        <x-testimonial-row class="mt-8" :testimonials="config('content.testimonials')" />
        <p class="mt-4 text-xs text-ink/50">Placeholder testimonials for this demo rebuild.</p>
    </section>

    <section class="mx-auto max-w-3xl px-4 pb-16">
        <h2 class="font-serif text-3xl">Questions before you apply</h2>
        <x-faq-accordion class="mt-6" :faqs="config('content.faqs')" />
    </section>
</x-public-layout>
