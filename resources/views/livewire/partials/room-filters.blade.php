<div class="grid gap-4 md:grid-cols-3 lg:grid-cols-6">
    <label class="text-sm">
        {{ __('catalog.filters.district') }}
        <select wire:model.live="district" class="mt-1 w-full border-ink/20 text-sm">
            <option value="">{{ __('catalog.filters.all_districts') }}</option>
            @foreach ($districts as $districtOption)
                <option value="{{ $districtOption->id }}">{{ $districtOption->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">
        {{ __('catalog.filters.min_price') }}
        <input type="number" wire:model.live.debounce.400ms="min_price" class="mt-1 w-full border-ink/20 text-sm" min="0">
    </label>
    <label class="text-sm">
        {{ __('catalog.filters.max_price') }}
        <input type="number" wire:model.live.debounce.400ms="max_price" class="mt-1 w-full border-ink/20 text-sm" min="0">
    </label>
    <label class="text-sm">
        {{ __('catalog.filters.available_from') }}
        <input type="date" wire:model.live="available_from" class="mt-1 w-full border-ink/20 text-sm">
    </label>
    <label class="text-sm">
        {{ __('catalog.filters.room_type') }}
        <select wire:model.live="type" class="mt-1 w-full border-ink/20 text-sm">
            <option value="">{{ __('catalog.filters.any_type') }}</option>
            @foreach ($types as $roomType)
                <option value="{{ $roomType->value }}">{{ $roomType->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">
        {{ __('catalog.filters.home_type') }}
        <select wire:model.live="kind" class="mt-1 w-full border-ink/20 text-sm">
            <option value="">{{ __('catalog.filters.any_kind') }}</option>
            @foreach ($kinds as $listingKind)
                <option value="{{ $listingKind->value }}">{{ $listingKind->label() }}</option>
            @endforeach
        </select>
    </label>
</div>
