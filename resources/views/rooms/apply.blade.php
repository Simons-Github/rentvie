<x-public-layout :title="__('application.page_title', ['title' => $room->title])">
    <div class="mx-auto max-w-3xl px-4 py-10">
        <p class="text-sm"><a href="{{ route('rooms.show', $room) }}" class="font-medium text-pine hover:underline">{{ __('application.back_to_room') }}</a></p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-balance">{{ __('application.heading', ['title' => $room->title]) }}</h1>
        <p class="mt-2 text-muted-foreground">{{ __('application.rent_meta', ['rent' => $room->monthlyRentFormatted(), 'district' => $room->property->district->label()]) }}</p>
        <livewire:application-wizard :room="$room" />
    </div>
</x-public-layout>
