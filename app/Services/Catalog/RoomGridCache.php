<?php

namespace App\Services\Catalog;

use App\Models\Amenity;
use App\Models\District;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;

class RoomGridCache
{
    public const VERSION_KEY = 'catalog.rooms.grid.version';

    /**
     * @param  array{
     *     district?: mixed,
     *     min_price?: mixed,
     *     max_price?: mixed,
     *     available_from?: ?string,
     *     type?: ?string,
     *     kind?: ?string
     * }  $filters
     */
    public function paginate(array $filters, int $page): LengthAwarePaginator
    {
        $perPage = (int) config('catalog.grid_per_page');
        $ttl = (int) config('catalog.grid_ttl');

        return Cache::remember(
            $this->key($filters, $page, $perPage),
            $ttl,
            fn (): LengthAwarePaginator => $this->query($filters)
                ->paginate($perPage, ['*'], 'page', $page),
        );
    }

    public static function flush(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    public static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public static function observeInventory(): void
    {
        foreach ([Room::class, Property::class, District::class, RoomImage::class, Amenity::class] as $model) {
            $model::saved(fn () => self::flush());
            $model::deleted(fn () => self::flush());
        }

        Room::restored(fn () => self::flush());
        Room::forceDeleted(fn () => self::flush());

        Lease::saved(function (Lease $lease): void {
            if ($lease->wasRecentlyCreated || $lease->wasChanged('status') || $lease->wasChanged('room_id')) {
                self::flush();
            }
        });
        Lease::deleted(fn () => self::flush());
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function key(array $filters, int $page, int $perPage): string
    {
        return 'catalog.rooms.grid.v'.self::version().'.'.hash('sha256', serialize([
            'district' => $this->nullableInt($filters['district'] ?? null),
            'min_price' => $this->nullableInt($filters['min_price'] ?? null),
            'max_price' => $this->nullableInt($filters['max_price'] ?? null),
            'available_from' => filled($filters['available_from'] ?? null) ? (string) $filters['available_from'] : null,
            'type' => filled($filters['type'] ?? null) ? (string) $filters['type'] : null,
            'kind' => filled($filters['kind'] ?? null) ? (string) $filters['kind'] : null,
            'page' => $page,
            'per_page' => $perPage,
        ]));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function query(array $filters): Builder
    {
        $district = $this->nullableInt($filters['district'] ?? null);
        $minPrice = $this->nullableInt($filters['min_price'] ?? null);
        $maxPrice = $this->nullableInt($filters['max_price'] ?? null);
        $availableFrom = filled($filters['available_from'] ?? null) ? (string) $filters['available_from'] : null;
        $type = filled($filters['type'] ?? null) ? (string) $filters['type'] : null;
        $kind = filled($filters['kind'] ?? null) ? (string) $filters['kind'] : null;

        return Room::query()
            ->published()
            ->whereDoesntHave('occupyingLease')
            ->with(['property.district', 'amenities', 'coverImage'])
            ->when($district, fn (Builder $query) => $query->whereHas(
                'property',
                fn (Builder $propertyQuery) => $propertyQuery->where('district_id', $district),
            ))
            ->when($kind, fn (Builder $query) => $query->whereHas(
                'property',
                fn (Builder $propertyQuery) => $propertyQuery->where('kind', $kind),
            ))
            ->when($type, fn (Builder $query) => $query->where('type', $type))
            ->when($minPrice, fn (Builder $query) => $query->where('monthly_rent_cents', '>=', $minPrice * 100))
            ->when($maxPrice, fn (Builder $query) => $query->where('monthly_rent_cents', '<=', $maxPrice * 100))
            ->when($availableFrom, fn (Builder $query) => $query->availableOn($availableFrom))
            ->orderBy('available_from')
            ->orderBy('id');
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }
}
