@props(['faqs'])

<div {{ $attributes->merge(['class' => 'divide-y divide-border border-y border-border']) }}>
    @foreach ($faqs as $faq)
        <details class="py-4">
            <summary class="cursor-pointer font-semibold">{{ $faq['question'] }}</summary>
            <p class="mt-2 max-w-prose text-muted-foreground">{{ $faq['answer'] }}</p>
        </details>
    @endforeach
</div>
