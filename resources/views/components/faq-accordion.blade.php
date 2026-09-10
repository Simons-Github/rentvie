@props(['faqs'])

<div {{ $attributes->merge(['class' => 'divide-y divide-ink/10 border-y border-ink/10']) }}>
    @foreach ($faqs as $faq)
        <details class="py-4">
            <summary class="cursor-pointer font-semibold">{{ $faq['question'] }}</summary>
            <p class="mt-2 text-ink/75">{{ $faq['answer'] }}</p>
        </details>
    @endforeach
</div>
