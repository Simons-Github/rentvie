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
        'contract_pdf_disk',
        'contract_pdf_path',
        'signed_at',
        'signature_ip',
        'signature_name',
        'signature_reminder_sent_at',
        'stripe_checkout_session_id',
        'deposit_amount',
        'first_month_rent_amount',
        'paid_at',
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
            'signed_at' => 'datetime',
            'signature_reminder_sent_at' => 'datetime',
            'deposit_amount' => 'integer',
            'first_month_rent_amount' => 'integer',
            'paid_at' => 'datetime',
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
        return $query->whereIn('status', LeaseStatus::occupying());
    }

    public function scopeDueForSignatureReminder(Builder $query, int $hours): Builder
    {
        return $query
            ->where('status', LeaseStatus::Sent)
            ->whereNotNull('contract_pdf_path')
            ->whereNotNull('contract_pdf_disk')
            ->whereNull('signature_reminder_sent_at')
            ->where('updated_at', '<=', now()->subHours($hours));
    }

    public function hasContractPdf(): bool
    {
        return filled($this->contract_pdf_path) && filled($this->contract_pdf_disk);
    }

    public function isAwaitingSignature(): bool
    {
        return $this->status === LeaseStatus::Sent && $this->hasContractPdf();
    }

    public function isSigned(): bool
    {
        return $this->status === LeaseStatus::Signed;
    }

    public function hasBeenSigned(): bool
    {
        return $this->status->hasBeenSigned();
    }

    public function isPaymentPending(): bool
    {
        return $this->status === LeaseStatus::PaymentPending;
    }

    public function isActive(): bool
    {
        return $this->status === LeaseStatus::Active;
    }

    public function canStartCheckout(): bool
    {
        return $this->status->canStartCheckout();
    }

    public function paymentTotalCents(): int
    {
        $deposit = $this->deposit_amount ?? $this->deposit_cents;
        $rent = $this->first_month_rent_amount ?? $this->monthly_rent_cents;

        return $deposit + $rent;
    }

    public function formattedEuroAmount(int $cents): string
    {
        return '€'.number_format($cents / 100, 0, '.', '');
    }

    public function formattedPaymentTotal(): string
    {
        return $this->formattedEuroAmount($this->paymentTotalCents());
    }
}
