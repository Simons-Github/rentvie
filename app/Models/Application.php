<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Database\Factories\ApplicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Application extends Model
{
    /** @use HasFactory<ApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'desired_move_in',
        'desired_duration_months',
        'motivation',
        'status',
        'reviewed_at',
        'reviewed_by',
        'rejection_reason',
        'review_reminder_sent_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'desired_move_in' => 'date',
            'desired_duration_months' => 'integer',
            'status' => ApplicationStatus::class,
            'reviewed_at' => 'datetime',
            'review_reminder_sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function lease(): HasOne
    {
        return $this->hasOne(Lease::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [
            ApplicationStatus::Submitted,
            ApplicationStatus::UnderReview,
        ]);
    }

    public function scopeDueForReviewReminder(Builder $query, int $hours): Builder
    {
        return $query
            ->open()
            ->whereNull('review_reminder_sent_at')
            ->where('created_at', '<=', now()->subHours($hours));
    }

    public function proposedEndsOn(): Carbon
    {
        return $this->desired_move_in->copy()->addMonths($this->desired_duration_months)->subDay();
    }
}
