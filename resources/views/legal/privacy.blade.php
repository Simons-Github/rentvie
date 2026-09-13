<x-public-layout :title="__('legal.privacy_heading')" :description="__('legal.privacy_intro')">
    <article class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-3xl font-semibold tracking-tight">{{ __('legal.privacy_heading') }}</h1>
        <div class="mt-6 max-w-prose space-y-4 text-muted-foreground">
            <p>{{ __('legal.privacy_intro') }}</p>
            <p>{{ __('legal.privacy_accounts') }}</p>
            <p>{{ __('legal.privacy_documents') }}</p>
            <p>{{ __('legal.privacy_contact', ['email' => config('rentvie.operator_email')]) }}</p>
        </div>
    </article>
</x-public-layout>
