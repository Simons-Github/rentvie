<?php

namespace App\Models;

use App\Enums\CommunityEventKind;
use Database\Factories\CommunityEventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class CommunityEvent extends Model
{
    /** @use HasFactory<CommunityEventFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'kind',
        'description',
        'location',
        'starts_at',
        'capacity',
        'residents_only',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => CommunityEventKind::class,
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'residents_only' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(CommunityEventRsvp::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('starts_at', '<', now())->orderByDesc('starts_at');
    }

    public function isUpcoming(): bool
    {
        return $this->starts_at->gte(now());
    }

    public function isFull(): bool
    {
        if ($this->capacity === null) {
            return false;
        }

        $rsvpCount = $this->rsvps_count ?? $this->rsvps()->count();

        return $rsvpCount >= $this->capacity;
    }

    public function hasRsvpFrom(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        if ($this->relationLoaded('rsvps')) {
            return $this->rsvps->contains('user_id', $user->id);
        }

        return $this->rsvps()->where('user_id', $user->id)->exists();
    }

    public function startsAtFormatted(): string
    {
        /** @var Carbon $startsAt */
        $startsAt = $this->starts_at;

        return $startsAt->locale(app()->getLocale())->isoFormat('ddd, D MMM YYYY, HH:mm');
    }
}
