<?php

namespace App\Models;

use App\Enums\LeaseStatus;
use App\Enums\RoomType;
use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;

class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'property_id',
        'title',
        'slug',
        'type',
        'monthly_rent_cents',
        'deposit_cents',
        'size_sqm',
        'available_from',
        'description',
        'video_tour_url',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => RoomType::class,
            'monthly_rent_cents' => 'integer',
            'deposit_cents' => 'integer',
            'size_sqm' => 'integer',
            'available_from' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(RoomImage::class)->where('is_cover', true)->orderBy('id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function occupyingLease(): HasOne
    {
        return $this->hasOne(Lease::class)->whereIn('status', [
            LeaseStatus::PendingSignature,
            LeaseStatus::Active,
        ]);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('rooms.is_published', true)
            ->whereHas('property', fn (Builder $propertyQuery) => $propertyQuery->published());
    }

    public function scopeAvailableOn(Builder $query, Carbon|string $date): Builder
    {
        return $query
            ->whereDate('available_from', '<=', $date)
            ->whereDoesntHave('occupyingLease');
    }

    public function isOccupied(): bool
    {
        return $this->occupyingLease()->exists();
    }

    public function monthlyRentFormatted(): string
    {
        return Number::currency($this->monthly_rent_cents / 100, in: 'EUR', locale: 'en');
    }

    public function depositFormatted(): string
    {
        return Number::currency($this->deposit_cents / 100, in: 'EUR', locale: 'en');
    }
}
