<x-app-layout>
    <x-slot name="header">
        <h2 class="font-serif text-2xl text-ink">{{ __('dashboard.heading') }}</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4">
            @if (session('status'))
                <p class="border border-pine/20 bg-pine/10 px-4 py-3 text-pine">{{ session('status') }}</p>
            @endif

            @forelse ($applications as $application)
                <article class="border border-ink/10 bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-serif text-2xl">{{ $application->room->title }}</h3>
                            <p class="text-sm text-ink/70">{{ __('dashboard.move_in', [
                                'district' => $application->room->property->district->label(),
                                'date' => $application->desired_move_in->toFormattedDateString(),
                            ]) }}</p>
                        </div>
                        <span class="bg-limestone px-3 py-1 text-sm font-semibold">{{ $application->status->label() }}</span>
                    </div>

                    <x-status-stepper class="mt-5" :application="$application" />

                    @if ($application->lease)
                        <livewire:lease-signature :lease="$application->lease" :key="'lease-'.$application->lease->id" />
                        @if ($application->lease->hasBeenSigned())
                            @include('leases.partials.payment', ['lease' => $application->lease])
                        @endif
                    @endif

                    <div class="mt-4 flex flex-wrap gap-3 text-sm">
                        <a href="{{ route('rooms.show', $application->room) }}" class="text-brick hover:underline">{{ __('dashboard.view_room') }}</a>
                        @foreach ($application->documents as $document)
                            <a href="{{ route('application-documents.show', $document) }}" class="text-brick hover:underline">{{ $document->type->label() }}</a>
                        @endforeach
                        @can('withdraw', $application)
                            <form method="POST" action="{{ route('applications.withdraw', $application) }}">
                                @csrf
                                <button class="text-brick hover:underline">{{ __('dashboard.withdraw') }}</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @empty
                <p class="border border-dashed border-ink/20 p-8">{{ __('dashboard.empty') }} <a href="{{ route('home') }}" class="text-brick hover:underline">{{ __('dashboard.browse_rooms') }}</a>.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
