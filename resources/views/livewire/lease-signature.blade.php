<div class="mt-5 border border-ink/10 bg-limestone/40 p-4">
    <h4 class="font-serif text-xl">{{ __('dashboard.lease.heading') }}</h4>

    @if ($lease->isAwaitingSignature())
        <p class="mt-2 text-sm text-ink/70">{{ __('dashboard.lease.please_sign') }}</p>
    @elseif ($lease->hasBeenSigned())
        <p class="mt-2 text-sm text-pine">{{ __('dashboard.lease.completed') }}</p>
    @else
        <p class="mt-2 text-sm text-ink/70">{{ __('dashboard.lease.preparing') }}</p>
    @endif

    @if ($lease->hasContractPdf())
        <div class="mt-4">
            <iframe
                src="{{ route('leases.contract', $lease) }}"
                title="{{ __('dashboard.lease.pdf_title') }}"
                class="h-80 w-full border border-ink/10 bg-white"
            ></iframe>
            <a href="{{ route('leases.contract', ['lease' => $lease, 'download' => 1]) }}" class="mt-2 inline-block text-sm text-brick hover:underline">
                {{ __('dashboard.lease.download') }}
            </a>
        </div>
    @endif

    @if ($lease->hasBeenSigned())
        <dl class="mt-4 space-y-1 text-sm text-ink/70">
            <div><dt class="inline font-semibold text-ink">{{ __('dashboard.lease.signed_as') }}</dt> <dd class="inline">{{ $lease->signature_name }}</dd></div>
            <div><dt class="inline font-semibold text-ink">{{ __('dashboard.lease.signed_at') }}</dt> <dd class="inline">{{ $lease->signed_at?->toDayDateTimeString() }}</dd></div>
        </dl>
    @elseif ($lease->isAwaitingSignature())
        <form wire:submit="sign" class="mt-4 space-y-4">
            <label class="block text-sm">
                {{ __('dashboard.lease.signature_name') }}
                <input type="text" wire:model="signature_name" autocomplete="name" class="mt-1 w-full border-ink/20">
                @error('signature_name') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" wire:model="accepted_terms" class="mt-1 border-ink/20">
                <span>{{ __('dashboard.lease.accept_terms') }}</span>
            </label>
            @error('accepted_terms') <p class="text-sm text-brick">{{ $message }}</p> @enderror
            <button type="submit" class="rounded-full bg-pine px-5 py-2 text-sm text-white">{{ __('dashboard.lease.submit') }}</button>
        </form>
    @endif
</div>
