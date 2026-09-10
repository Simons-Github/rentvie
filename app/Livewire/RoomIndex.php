<?php

namespace App\Livewire;

use App\Enums\ListingKind;
use App\Enums\RoomType;
use App\Models\District;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class RoomIndex extends Component
{
    use WithPagination;

    #[Url]
    public mixed $district = null;

    #[Url]
    public mixed $min_price = null;

    #[Url]
    public mixed $max_price = null;

    #[Url]
    public ?string $available_from = null;

    #[Url]
    public ?string $type = null;

    #[Url]
    public ?string $kind = null;

    public function updating(string $property): void
    {
        if ($property !== 'page') {
            $this->resetPage();
        }
    }

    public function render(): View
    {
        $rooms = Room::query()
            ->published()
            ->whereDoesntHave('occupyingLease')
            ->with(['property.district', 'amenities', 'coverImage'])
            ->when($this->district, fn ($query) => $query->whereHas(
                'property',
                fn ($propertyQuery) => $propertyQuery->where('district_id', $this->district),
            ))
            ->when($this->kind, fn ($query) => $query->whereHas(
                'property',
                fn ($propertyQuery) => $propertyQuery->where('kind', $this->kind),
            ))
            ->when($this->type, fn ($query) => $query->where('type', $this->type))
            ->when($this->min_price, fn ($query) => $query->where('monthly_rent_cents', '>=', ((int) $this->min_price) * 100))
            ->when($this->max_price, fn ($query) => $query->where('monthly_rent_cents', '<=', ((int) $this->max_price) * 100))
            ->when($this->available_from, fn ($query) => $query->availableOn($this->available_from))
            ->orderBy('available_from')
            ->orderBy('id')
            ->paginate(9);

        return view('livewire.room-index', [
            'rooms' => $rooms,
            'districts' => District::query()->orderBy('number')->get(),
            'types' => RoomType::cases(),
            'kinds' => ListingKind::cases(),
        ]);
    }
}
