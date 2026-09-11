@props(['application'])

@php
    use App\Enums\LeaseStatus;

    $leaseStatus = $application->lease?->status;
    $contractLabel = match ($leaseStatus) {
        LeaseStatus::Sent => __('dashboard.stepper.please_sign'),
        LeaseStatus::Signed => __('dashboard.stepper.contract_complete'),
        default => __('dashboard.stepper.contract'),
    };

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
            'label' => $contractLabel,
            'done' => in_array($leaseStatus, [LeaseStatus::Sent, LeaseStatus::Signed], true),
        ],
        [
            'label' => __('dashboard.stepper.move_in'),
            'done' => $leaseStatus === LeaseStatus::Signed,
        ],
    ];
@endphp

<ol {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-2 text-xs sm:grid-cols-3 md:grid-cols-5']) }}>
    @foreach ($steps as $step)
        <li class="{{ $step['done'] ? 'font-semibold text-pine' : 'text-ink/40' }}">{{ $step['label'] }}</li>
    @endforeach
</ol>
