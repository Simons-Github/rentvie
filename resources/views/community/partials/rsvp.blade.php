@php
    $user = auth()->user();
    $hasRsvp = $event->hasRsvpFrom($user);
@endphp

@if ($hasRsvp)
    <form method="POST" action="{{ route('community.rsvp.destroy', $event) }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex min-h-11 items-center rounded-full border border-border px-4 text-sm font-medium hover:bg-muted">
            {{ __('community.cancel_rsvp') }}
        </button>
    </form>
@elseif ($event->isFull())
    <p class="text-sm font-medium text-ink/60">{{ __('community.full') }}</p>
@elseif ($event->residents_only && ! $isResident)
    <p class="text-sm text-ink/60">{{ __('community.residents_gate') }}</p>
@elseif ($user)
    <form method="POST" action="{{ route('community.rsvp.store', $event) }}">
        @csrf
        <button type="submit" class="inline-flex min-h-11 items-center rounded-full bg-pine px-4 text-sm font-semibold text-white hover:bg-pine-dark">
            {{ __('community.rsvp') }}
        </button>
    </form>
@else
    <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-full bg-pine px-4 text-sm font-semibold text-white hover:bg-pine-dark">
        {{ __('community.rsvp_login') }}
    </a>
@endif
