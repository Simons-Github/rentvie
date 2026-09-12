<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold tracking-tight">{{ __('dashboard.heading') }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4">
            @if (session('status'))
                <p class="rounded-xl bg-pine/10 px-4 py-3 text-pine">{{ session('status') }}</p>
            @endif

            @forelse ($applications as $application)
                <article class="overflow-hidden rounded-xl border border-border bg-white shadow-card">
                    <div class="flex flex-col gap-4 p-5 sm:flex-row">
                        <a href="{{ route('rooms.show', $application->room) }}" class="shrink-0">
                            <img
                                src="{{ $application->room->coverImage?->url() ?? asset('images/room-placeholder.svg') }}"
                                alt="{{ $application->room->title }}"
                                class="h-28 w-full rounded-xl object-cover sm:w-40"
                            >
                        </a>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-xl font-semibold">{{ $application->room->title }}</h3>
                                    <p class="text-sm text-muted-foreground">{{ __('dashboard.move_in', [
                                        'district' => $application->room->property->district->label(),
                                        'date' => $application->desired_move_in->isoFormat('LL'),
                                    ]) }}</p>
                                </div>
                                <span class="rounded-full bg-muted px-3 py-1 text-sm font-semibold">{{ $application->status->label() }}</span>
                            </div>
                            <x-status-stepper class="mt-5" :application="$application" />
                        </div>
                    </div>

                    <div class="border-t border-border px-5 pb-5">
                        @if ($application->lease)
                            <livewire:lease-signature :lease="$application->lease" :key="'lease-'.$application->lease->id" />
                            @if ($application->lease->hasBeenSigned())
                                @include('leases.partials.payment', ['lease' => $application->lease])
                            @endif
                        @endif

                        <div class="mt-4 flex flex-wrap gap-3 text-sm">
                            <a href="{{ route('rooms.show', $application->room) }}" class="font-medium text-pine hover:underline">{{ __('dashboard.view_room') }}</a>
                            @foreach ($application->documents as $document)
                                <a href="{{ route('application-documents.show', $document) }}" class="font-medium text-pine hover:underline">{{ $document->type->label() }}</a>
                            @endforeach
                            @can('withdraw', $application)
                                <form method="POST" action="{{ route('applications.withdraw', $application) }}">
                                    @csrf
                                    <button class="font-medium text-brick hover:underline">{{ __('dashboard.withdraw') }}</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-border p-8 text-muted-foreground">{{ __('dashboard.empty') }} <a href="{{ route('home') }}" class="font-medium text-pine hover:underline">{{ __('dashboard.browse_rooms') }}</a>.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
