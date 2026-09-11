<x-public-layout :title="__('application.page_title', ['title' => $room->title])">
    <div class="mx-auto max-w-3xl px-4 py-10">
        <p class="text-sm"><a href="{{ route('rooms.show', $room) }}" class="text-brick hover:underline">{{ __('application.back_to_room') }}</a></p>
        <h1 class="mt-3 font-serif text-4xl">{{ __('application.heading', ['title' => $room->title]) }}</h1>
        <p class="mt-2 text-ink/70">{{ __('application.rent_meta', ['rent' => $room->monthlyRentFormatted(), 'district' => $room->property->district->label()]) }}</p>
        <livewire:application-wizard :room="$room" />
    </div>
</x-public-layout>
