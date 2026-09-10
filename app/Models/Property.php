<?php

namespace App\Models;

use App\Enums\ListingKind;
use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    protected $fillable = [
        'district_id',
        'name',
        'slug',
        'kind',
        'street_address',
        'postal_code',
        'latitude',
        'longitude',
        'registration_possible',
        'community_note',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => ListingKind::class,
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'registration_possible' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function fullAddress(): string
    {
        return "{$this->street_address}, {$this->postal_code} Vienna";
    }
}
