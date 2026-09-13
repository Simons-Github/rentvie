<?php

namespace App\Models;

use App\Enums\LeaseStatus;
use App\Enums\RoleName;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasLocalePreference
{
    /** @use HasFactory<UserFactory> */
    use Billable, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'locale',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'locale' => 'en',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class);
    }

    public function canDeleteAccount(): bool
    {
        return ! $this->applications()->exists() && ! $this->leases()->exists();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole(RoleName::Admin);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(RoleName::Admin);
    }

    public function isApplicant(): bool
    {
        return $this->hasRole(RoleName::Applicant);
    }

    public function isResident(): bool
    {
        $statuses = array_values(array_filter(
            LeaseStatus::occupying(),
            fn (LeaseStatus $status): bool => ! in_array($status, [LeaseStatus::Draft, LeaseStatus::Sent], true),
        ));

        return $this->leases()->whereIn('status', $statuses)->exists();
    }

    public function preferredLocale(): string
    {
        $locale = $this->locale;

        if (is_string($locale) && in_array($locale, config('app.available_locales'), true)) {
            return $locale;
        }

        return config('app.locale');
    }
}
