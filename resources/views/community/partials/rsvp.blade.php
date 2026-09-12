@php
    $user = auth()->user();
    $hasRsvp = $event->hasRsvpFrom($user);
@endphp

@if ($hasRsvp)
    <form method="POST" action="{{ route('community.rsvp.destroy', $event) }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="border border-ink/20 px-4 py-2 text-sm font-medium text-ink hover:border-brick hover:text-brick">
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
        <button type="submit" class="bg-pine px-4 py-2 text-sm font-medium text-white hover:bg-pine-dark">
            {{ __('community.rsvp') }}
        </button>
    </form>
@else
    <a href="{{ route('login') }}" class="inline-block bg-pine px-4 py-2 text-sm font-medium text-white hover:bg-pine-dark">
        {{ __('community.rsvp_login') }}
    </a>
@endif
