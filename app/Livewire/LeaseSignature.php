<?php

namespace App\Livewire;

use App\Actions\Lease\SignLeaseAction;
use App\Exceptions\LeaseNotSignableException;
use App\Models\Lease;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

class LeaseSignature extends Component
{
    #[Locked]
    public Lease $lease;

    public string $signature_name = '';

    public bool $accepted_terms = false;

    public function mount(Lease $lease): void
    {
        $this->lease = $lease->loadMissing(['user', 'room']);
        $this->authorize('view', $this->lease);
    }

    public function sign(SignLeaseAction $action): void
    {
        $this->authorize('sign', $this->lease);
        $this->hitLimiter();

        $this->validate([
            'signature_name' => ['required', 'string', 'max:255'],
            'accepted_terms' => ['accepted'],
        ]);

        try {
            $action->handle(
                $this->lease,
                auth()->user(),
                $this->signature_name,
                request()->ip() ?? '0.0.0.0',
            );
        } catch (LeaseNotSignableException $exception) {
            throw ValidationException::withMessages([
                'signature_name' => $exception->getMessage(),
            ]);
        }

        $this->lease->refresh();
        $this->reset(['signature_name', 'accepted_terms']);
        session()->flash('status', __('dashboard.lease.flash_signed'));
    }

    public function render(): View
    {
        return view('livewire.lease-signature');
    }

    private function hitLimiter(): void
    {
        $key = 'leases:'.auth()->id();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'signature_name' => __('dashboard.lease.rate_limited'),
            ]);
        }

        RateLimiter::hit($key, 60);
    }
}
