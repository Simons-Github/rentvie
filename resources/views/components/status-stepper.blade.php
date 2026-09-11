@props(['application'])

@php
    $steps = [
        [
            'label' => __('dashboard.stepper.request_sent'),
            'done' => in_array($application->status->value, ['submitted', 'under_review', 'accepted', 'rejected'], true),
        ],
        [
            'label' => __('dashboard.stepper.in_review'),
            'done' => in_array($application->status->value, ['under_review', 'accepted', 'rejected'], true),
        ],
        [
            'label' => __('dashboard.stepper.accepted'),
            'done' => $application->status->value === 'accepted',
        ],
        [
            'label' => __('dashboard.stepper.contract_pending'),
            'done' => in_array($application->lease?->status->value, ['pending_signature', 'active'], true),
        ],
        [
            'label' => __('dashboard.stepper.move_in'),
            'done' => $application->lease?->status->value === 'active',
        ],
    ];
@endphp

<ol {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-2 text-xs md:grid-cols-5']) }}>
    @foreach ($steps as $step)
        <li class="{{ $step['done'] ? 'font-semibold text-pine' : 'text-ink/40' }}">{{ $step['label'] }}</li>
    @endforeach
</ol>
