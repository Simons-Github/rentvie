@props(['testimonials'])

<div {{ $attributes->merge(['class' => 'grid gap-6 md:grid-cols-3']) }}>
    @foreach ($testimonials as $testimonial)
        <figure class="rounded-xl border border-border bg-white p-5">
            <img src="{{ $testimonial['photo'] }}" alt="" class="h-14 w-14 rounded-full object-cover">
            <blockquote class="mt-4 text-muted-foreground">“{{ $testimonial['quote'] }}”</blockquote>
            <figcaption class="mt-3 text-sm font-semibold">{{ $testimonial['name'] }}</figcaption>
        </figure>
    @endforeach
</div>
