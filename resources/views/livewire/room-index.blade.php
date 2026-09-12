<div>
    <section class="sticky top-16 z-20 border-b border-border bg-white/95 backdrop-blur" id="rooms">
        <div class="mx-auto max-w-6xl px-4 py-3">
            <div class="md:hidden">
                <details class="rounded-xl border border-border bg-white p-3">
                    <summary class="cursor-pointer text-sm font-semibold">{{ __('catalog.filter_rooms') }}</summary>
                    <div class="mt-3">
                        @include('livewire.partials.room-filters')
                    </div>
                </details>
            </div>
            <div class="hidden md:block">
                @include('livewire.partials.room-filters')
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($rooms as $room)
                <x-room-card :room="$room" />
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-border p-10 text-muted-foreground">{{ __('catalog.empty') }}</p>
            @endforelse
        </div>

        @if ($rooms->hasPages())
            <nav class="mt-10 flex items-center justify-between text-sm" aria-label="{{ __('catalog.pagination_label') }}">
                @if ($rooms->onFirstPage())
                    <span class="text-muted-foreground">{{ __('catalog.previous') }}</span>
                @else
                    <button type="button" wire:click="previousPage" class="font-medium text-pine hover:underline">{{ __('catalog.previous') }}</button>
                @endif

                <span class="text-muted-foreground">{{ __('catalog.page', ['current' => $rooms->currentPage(), 'last' => $rooms->lastPage()]) }}</span>

                @if ($rooms->hasMorePages())
                    <button type="button" wire:click="nextPage" class="font-medium text-pine hover:underline">{{ __('catalog.next') }}</button>
                @else
                    <span class="text-muted-foreground">{{ __('catalog.next') }}</span>
                @endif
            </nav>
        @endif
    </section>
</div>
