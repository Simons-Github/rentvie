<div class="mt-5 rounded-xl bg-muted p-4">
    <h4 class="text-lg font-semibold">{{ __('dashboard.payment.heading') }}</h4>

    @if ($lease->isActive())
        <p class="mt-2 text-sm text-pine">{{ __('dashboard.payment.completed') }}</p>
        <dl class="mt-4 space-y-1 text-sm text-muted-foreground">
            <div>
                <dt class="inline font-semibold text-foreground">{{ __('dashboard.payment.amount') }}</dt>
                <dd class="inline">{{ $lease->formattedPaymentTotal() }}</dd>
            </div>
            <div>
                <dt class="inline font-semibold text-foreground">{{ __('dashboard.payment.paid_at') }}</dt>
                <dd class="inline">{{ $lease->paid_at?->isoFormat('LLL') }}</dd>
            </div>
        </dl>
    @elseif ($lease->isPaymentPending())
        <p class="mt-2 text-sm text-muted-foreground">{{ __('dashboard.payment.pending') }}</p>
        <p class="mt-1 text-sm text-muted-foreground">{{ __('dashboard.payment.total', ['amount' => $lease->formattedPaymentTotal()]) }}</p>
        <form method="POST" action="{{ route('leases.checkout', $lease) }}" class="mt-4">
            @csrf
            <button type="submit" class="inline-flex min-h-11 items-center rounded-full bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">{{ __('dashboard.payment.retry') }}</button>
        </form>
    @elseif ($lease->isSigned())
        <p class="mt-2 text-sm text-muted-foreground">{{ __('dashboard.payment.please_pay') }}</p>
        <p class="mt-1 text-sm text-muted-foreground">{{ __('dashboard.payment.total', ['amount' => $lease->formattedPaymentTotal()]) }}</p>
        <form method="POST" action="{{ route('leases.checkout', $lease) }}" class="mt-4">
            @csrf
            <button type="submit" class="inline-flex min-h-11 items-center rounded-full bg-pine px-5 text-sm font-semibold text-white hover:bg-pine-dark">{{ __('dashboard.payment.pay') }}</button>
        </form>
    @endif
</div>
