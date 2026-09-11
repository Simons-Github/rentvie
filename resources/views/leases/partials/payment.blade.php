<div class="mt-5 border border-ink/10 bg-limestone/40 p-4">
    <h4 class="font-serif text-xl">{{ __('dashboard.payment.heading') }}</h4>

    @if ($lease->isActive())
        <p class="mt-2 text-sm text-pine">{{ __('dashboard.payment.completed') }}</p>
        <dl class="mt-4 space-y-1 text-sm text-ink/70">
            <div>
                <dt class="inline font-semibold text-ink">{{ __('dashboard.payment.amount') }}</dt>
                <dd class="inline">{{ $lease->formattedPaymentTotal() }}</dd>
            </div>
            <div>
                <dt class="inline font-semibold text-ink">{{ __('dashboard.payment.paid_at') }}</dt>
                <dd class="inline">{{ $lease->paid_at?->toDayDateTimeString() }}</dd>
            </div>
        </dl>
    @elseif ($lease->isPaymentPending())
        <p class="mt-2 text-sm text-ink/70">{{ __('dashboard.payment.pending') }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ __('dashboard.payment.total', ['amount' => $lease->formattedPaymentTotal()]) }}</p>
        <form method="POST" action="{{ route('leases.checkout', $lease) }}" class="mt-4">
            @csrf
            <button type="submit" class="rounded-full bg-pine px-5 py-2 text-sm text-white">{{ __('dashboard.payment.retry') }}</button>
        </form>
    @elseif ($lease->isSigned())
        <p class="mt-2 text-sm text-ink/70">{{ __('dashboard.payment.please_pay') }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ __('dashboard.payment.total', ['amount' => $lease->formattedPaymentTotal()]) }}</p>
        <form method="POST" action="{{ route('leases.checkout', $lease) }}" class="mt-4">
            @csrf
            <button type="submit" class="rounded-full bg-pine px-5 py-2 text-sm text-white">{{ __('dashboard.payment.pay') }}</button>
        </form>
    @endif
</div>
