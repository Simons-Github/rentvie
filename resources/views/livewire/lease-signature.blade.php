<div class="mt-5 rounded-xl bg-muted p-4">
    <h4 class="text-lg font-semibold">{{ __('dashboard.lease.heading') }}</h4>

    @if ($lease->isAwaitingSignature())
        <p class="mt-2 text-sm text-muted-foreground">{{ __('dashboard.lease.please_sign') }}</p>
    @elseif ($lease->hasBeenSigned())
        <p class="mt-2 text-sm text-pine">{{ __('dashboard.lease.completed') }}</p>
    @else
        <p class="mt-2 text-sm text-muted-foreground">{{ __('dashboard.lease.preparing') }}</p>
    @endif

    @if ($lease->hasContractPdf())
        <div class="mt-4" wire:ignore>
            <iframe
                src="{{ route('leases.contract', $lease, absolute: false) }}"
                title="{{ __('dashboard.lease.pdf_title') }}"
                class="h-80 w-full rounded-xl border border-border bg-white"
            ></iframe>
            <a href="{{ route('leases.contract', ['lease' => $lease, 'download' => 1], false) }}" class="mt-2 inline-block text-sm font-medium text-pine hover:underline">
                {{ __('dashboard.lease.download') }}
            </a>
        </div>
    @endif

    @if ($lease->hasBeenSigned())
        <dl class="mt-4 space-y-1 text-sm text-muted-foreground">
            <div><dt class="inline font-semibold text-foreground">{{ __('dashboard.lease.signed_as') }}</dt> <dd class="inline">{{ $lease->signature_name }}</dd></div>
            <div><dt class="inline font-semibold text-foreground">{{ __('dashboard.lease.signed_at') }}</dt> <dd class="inline">{{ $lease->signed_at?->isoFormat('LLL') }}</dd></div>
        </dl>
    @elseif ($lease->isAwaitingSignature())
        <form wire:submit="sign" class="mt-4 space-y-4">
            <label class="block text-sm font-medium">
                {{ __('dashboard.lease.signature_name') }}
                <input type="text" wire:model="signature_name" autocomplete="name" class="mt-1 w-full rounded-lg border-border focus:border-pine focus:ring-pine">
                @error('signature_name') <span class="text-brick">{{ $message }}</span> @enderror
            </label>
            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" wire:model="accepted_terms" class="mt-1 rounded border-border text-pine focus:ring-pine">
                <span>{{ __('dashboard.lease.accept_terms') }}</span>
            </label>
            @error('accepted_terms') <p class="text-sm text-brick">{{ $message }}</p> @enderror
            <button type="submit" class="inline-flex min-h-11 items-center rounded-full bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">{{ __('dashboard.lease.submit') }}</button>
        </form>
    @endif
</div>
