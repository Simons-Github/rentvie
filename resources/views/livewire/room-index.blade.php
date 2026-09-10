<div>
    <section class="mx-auto max-w-6xl px-4 pb-6" id="rooms">
        <div class="md:hidden">
            <details class="border border-ink/10 bg-white p-4">
                <summary class="cursor-pointer font-semibold">Filter rooms</summary>
                <div class="mt-4">
                    @include('livewire.partials.room-filters')
                </div>
            </details>
        </div>

        <div class="hidden border border-ink/10 bg-white p-4 md:block md:p-5">
            <p class="font-semibold">Find a room</p>
            <div class="mt-4">
                @include('livewire.partials.room-filters')
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($rooms as $room)
                <x-room-card :room="$room" />
            @empty
                <p class="col-span-full border border-dashed border-ink/20 p-8 text-ink/70">No rooms match those filters. Try another district or a later move-in date.</p>
            @endforelse
        </div>

        @if ($rooms->hasPages())
            <nav class="mt-8 flex items-center justify-between text-sm" aria-label="Room pagination">
                @if ($rooms->onFirstPage())
                    <span class="text-ink/40">Previous</span>
                @else
                    <button type="button" wire:click="previousPage" class="text-pine hover:underline">Previous</button>
                @endif

                <span>Page {{ $rooms->currentPage() }} of {{ $rooms->lastPage() }}</span>

                @if ($rooms->hasMorePages())
                    <button type="button" wire:click="nextPage" class="text-pine hover:underline">Next</button>
                @else
                    <span class="text-ink/40">Next</span>
                @endif
            </nav>
        @endif
    </section>
</div>
