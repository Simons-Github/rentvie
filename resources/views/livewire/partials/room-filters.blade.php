<div class="grid gap-4 md:grid-cols-3 lg:grid-cols-6">
    <label class="text-sm">
        District
        <select wire:model.live="district" class="mt-1 w-full border-ink/20 text-sm">
            <option value="">All districts</option>
            @foreach ($districts as $districtOption)
                <option value="{{ $districtOption->id }}">{{ $districtOption->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">
        Min €
        <input type="number" wire:model.live.debounce.400ms="min_price" class="mt-1 w-full border-ink/20 text-sm" min="0">
    </label>
    <label class="text-sm">
        Max €
        <input type="number" wire:model.live.debounce.400ms="max_price" class="mt-1 w-full border-ink/20 text-sm" min="0">
    </label>
    <label class="text-sm">
        Available from
        <input type="date" wire:model.live="available_from" class="mt-1 w-full border-ink/20 text-sm">
    </label>
    <label class="text-sm">
        Room type
        <select wire:model.live="type" class="mt-1 w-full border-ink/20 text-sm">
            <option value="">Any</option>
            @foreach ($types as $roomType)
                <option value="{{ $roomType->value }}">{{ $roomType->label() }}</option>
            @endforeach
        </select>
    </label>
    <label class="text-sm">
        Home type
        <select wire:model.live="kind" class="mt-1 w-full border-ink/20 text-sm">
            <option value="">WG or apartment</option>
            @foreach ($kinds as $listingKind)
                <option value="{{ $listingKind->value }}">{{ $listingKind->label() }}</option>
            @endforeach
        </select>
    </label>
</div>
