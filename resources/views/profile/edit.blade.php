<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold tracking-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4">
            <div class="rounded-xl border border-border bg-white p-6 shadow-card">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="rounded-xl border border-border bg-white p-6 shadow-card">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-xl border border-border bg-white p-6 shadow-card">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
