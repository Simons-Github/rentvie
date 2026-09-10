<x-public-layout :title="'Apply — '.$room->title">
    <div class="mx-auto max-w-3xl px-4 py-10">
        <p class="text-sm"><a href="{{ route('rooms.show', $room) }}" class="text-brick hover:underline">Back to room</a></p>
        <h1 class="mt-3 font-serif text-4xl">Apply for {{ $room->title }}</h1>
        <p class="mt-2 text-ink/70">{{ $room->monthlyRentFormatted() }} all-inclusive · {{ $room->property->district->label() }}</p>
        <livewire:application-wizard :room="$room" />
    </div>
</x-public-layout>
