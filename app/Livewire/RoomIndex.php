<?php

namespace App\Livewire;

use App\Enums\ListingKind;
use App\Enums\RoomType;
use App\Models\District;
use App\Services\Catalog\RoomGridCache;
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

    public function render(RoomGridCache $grid): View
    {
        return view('livewire.room-index', [
            'rooms' => $grid->paginate([
                'district' => $this->district,
                'min_price' => $this->min_price,
                'max_price' => $this->max_price,
                'available_from' => $this->available_from,
                'type' => $this->type,
                'kind' => $this->kind,
            ], (int) $this->getPage()),
            'districts' => District::query()->orderBy('number')->get(),
            'types' => RoomType::cases(),
            'kinds' => ListingKind::cases(),
        ]);
    }
}
