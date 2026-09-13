@props(['application'])

@php
    use App\Enums\ApplicationStatus;
    use App\Enums\LeaseStatus;

    $leaseStatus = $application->lease?->status;
    $contractLabel = match ($leaseStatus) {
        LeaseStatus::Sent => __('dashboard.stepper.please_sign'),
        LeaseStatus::Signed, LeaseStatus::PaymentPending, LeaseStatus::Active => __('dashboard.stepper.contract_complete'),
        default => __('dashboard.stepper.contract'),
    };

    $paymentLabel = match ($leaseStatus) {
        LeaseStatus::PaymentPending => __('dashboard.stepper.payment_pending'),
        LeaseStatus::Active => __('dashboard.stepper.payment_complete'),
        default => __('dashboard.stepper.payment'),
    };

    $steps = [
        [
            'label' => __('dashboard.stepper.request_sent'),
            'done' => in_array($application->status, [
                ApplicationStatus::Submitted,
                ApplicationStatus::UnderReview,
                ApplicationStatus::Accepted,
                ApplicationStatus::Rejected,
                ApplicationStatus::Withdrawn,
            ], true),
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
            'done' => in_array($leaseStatus, [LeaseStatus::Sent, LeaseStatus::Signed, LeaseStatus::PaymentPending, LeaseStatus::Active], true),
        ],
        [
            'label' => $paymentLabel,
            'done' => $leaseStatus === LeaseStatus::Active,
        ],
        [
            'label' => __('dashboard.stepper.move_in'),
            'done' => $leaseStatus === LeaseStatus::Active,
        ],
    ];
@endphp

<ol {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-2 text-xs sm:grid-cols-3 md:grid-cols-6']) }}>
    @foreach ($steps as $step)
        <li class="{{ $step['done'] ? 'font-semibold text-pine' : 'text-muted-foreground' }}">{{ $step['label'] }}</li>
    @endforeach
</ol>
