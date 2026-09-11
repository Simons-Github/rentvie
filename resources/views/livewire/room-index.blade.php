<div>
    <section class="mx-auto max-w-6xl px-4 pb-6" id="rooms">
        <div class="md:hidden">
            <details class="border border-ink/10 bg-white p-4">
                <summary class="cursor-pointer font-semibold">{{ __('catalog.filter_rooms') }}</summary>
                <div class="mt-4">
                    @include('livewire.partials.room-filters')
                </div>
            </details>
        </div>

        <div class="hidden border border-ink/10 bg-white p-4 md:block md:p-5">
            <p class="font-semibold">{{ __('catalog.find_a_room') }}</p>
            <div class="mt-4">
                @include('livewire.partials.room-filters')
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($rooms as $room)
                <x-room-card :room="$room" />
            @empty
                <p class="col-span-full border border-dashed border-ink/20 p-8 text-ink/70">{{ __('catalog.empty') }}</p>
            @endforelse
        </div>

        @if ($rooms->hasPages())
            <nav class="mt-8 flex items-center justify-between text-sm" aria-label="{{ __('catalog.pagination_label') }}">
                @if ($rooms->onFirstPage())
                    <span class="text-ink/40">{{ __('catalog.previous') }}</span>
                @else
                    <button type="button" wire:click="previousPage" class="text-pine hover:underline">{{ __('catalog.previous') }}</button>
                @endif

                <span>{{ __('catalog.page', ['current' => $rooms->currentPage(), 'last' => $rooms->lastPage()]) }}</span>

                @if ($rooms->hasMorePages())
                    <button type="button" wire:click="nextPage" class="text-pine hover:underline">{{ __('catalog.next') }}</button>
                @else
                    <span class="text-ink/40">{{ __('catalog.next') }}</span>
                @endif
            </nav>
        @endif
    </section>
</div>
