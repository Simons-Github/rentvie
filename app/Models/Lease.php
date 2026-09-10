<?php

namespace App\Models;

use App\Enums\LeaseStatus;
use Database\Factories\LeaseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lease extends Model
{
    /** @use HasFactory<LeaseFactory> */
    use HasFactory;

    protected $fillable = [
        'application_id',
        'room_id',
        'user_id',
        'starts_on',
        'ends_on',
        'monthly_rent_cents',
        'deposit_cents',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'monthly_rent_cents' => 'integer',
            'deposit_cents' => 'integer',
            'status' => LeaseStatus::class,
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOccupying(Builder $query): Builder
    {
        return $query->whereIn('status', [
            LeaseStatus::PendingSignature,
            LeaseStatus::Active,
        ]);
    }
}
