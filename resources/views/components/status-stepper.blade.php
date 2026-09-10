@props(['application'])

@php
    $steps = [
        'Request sent' => in_array($application->status->value, ['submitted', 'under_review', 'accepted', 'rejected'], true),
        'In review' => in_array($application->status->value, ['under_review', 'accepted', 'rejected'], true),
        'Accepted' => $application->status->value === 'accepted',
        'Contract pending' => in_array($application->lease?->status->value, ['pending_signature', 'active'], true),
        'Move-in' => $application->lease?->status->value === 'active',
    ];
@endphp

<ol {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-2 text-xs md:grid-cols-5']) }}>
    @foreach ($steps as $label => $done)
        <li class="{{ $done ? 'font-semibold text-pine' : 'text-ink/40' }}">{{ $label }}</li>
    @endforeach
</ol>
