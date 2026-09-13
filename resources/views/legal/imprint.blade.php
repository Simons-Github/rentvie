<x-public-layout :title="__('legal.imprint_heading')" :description="__('legal.imprint_intro')">
    <article class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-3xl font-semibold tracking-tight">{{ __('legal.imprint_heading') }}</h1>
        <div class="mt-6 max-w-prose space-y-4 text-muted-foreground">
            <p>{{ __('legal.imprint_intro') }}</p>
            <p>
                {{ config('rentvie.operator_name') }}<br>
                <a class="font-medium text-pine hover:underline" href="mailto:{{ config('rentvie.operator_email') }}">{{ config('rentvie.operator_email') }}</a>
            </p>
            <p>{{ __('legal.imprint_no_offer') }}</p>
        </div>
    </article>
</x-public-layout>
