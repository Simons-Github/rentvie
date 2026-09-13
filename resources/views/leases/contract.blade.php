<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ __('lease.title', locale: 'en') }} / {{ __('lease.title', locale: 'de') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1a1a1a; line-height: 1.45; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 18px 0 8px; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        .muted { color: #555; font-size: 10px; }
        .notice { background: #f4f1ea; padding: 8px 10px; margin: 12px 0 18px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { text-align: left; vertical-align: top; padding: 4px 6px 4px 0; }
        th { width: 32%; color: #555; font-weight: normal; }
        .clause { margin-bottom: 10px; }
        .clause strong { display: block; margin-bottom: 2px; }
        .lang { color: #666; font-size: 10px; }
    </style>
</head>
<body>
    <h1>{{ __('lease.title', locale: 'en') }} / {{ __('lease.title', locale: 'de') }}</h1>
    <p class="muted">{{ __('lease.subtitle', locale: 'en') }} · {{ __('lease.subtitle', locale: 'de') }}</p>
    <div class="notice">
        {{ __('lease.demo_notice', locale: 'en') }}<br>
        {{ __('lease.demo_notice', locale: 'de') }}
    </div>

    <h2>{{ __('lease.parties', locale: 'en') }} / {{ __('lease.parties', locale: 'de') }}</h2>
    <table>
        <tr>
            <th>{{ __('lease.landlord', locale: 'en') }} / {{ __('lease.landlord', locale: 'de') }}</th>
            <td>{{ __('lease.landlord_name', locale: 'en') }}</td>
        </tr>
        <tr>
            <th>{{ __('lease.tenant', locale: 'en') }} / {{ __('lease.tenant', locale: 'de') }}</th>
            <td>{{ $lease->user->name }}<br>{{ $lease->user->email }}</td>
        </tr>
    </table>

    <h2>{{ __('lease.room', locale: 'en') }} / {{ __('lease.room', locale: 'de') }}</h2>
    <table>
        <tr>
            <th>{{ __('lease.address', locale: 'en') }} / {{ __('lease.address', locale: 'de') }}</th>
            <td>{{ $lease->room->title }}<br>{{ $lease->room->property->fullAddress() }}</td>
        </tr>
        <tr>
            <th>{{ __('lease.room_type', locale: 'en') }} / {{ __('lease.room_type', locale: 'de') }}</th>
            <td>{{ $lease->room->type->label() }}</td>
        </tr>
        <tr>
            <th>{{ __('lease.monthly_rent', locale: 'en') }} / {{ __('lease.monthly_rent', locale: 'de') }}</th>
            <td>{{ $lease->room->monthlyRentFormatted() }}</td>
        </tr>
        <tr>
            <th>{{ __('lease.deposit_title', locale: 'en') }} / {{ __('lease.deposit_title', locale: 'de') }}</th>
            <td>{{ $lease->room->depositFormatted() }}</td>
        </tr>
    </table>

    <h2>{{ __('lease.term', locale: 'en') }} / {{ __('lease.term', locale: 'de') }}</h2>
    <table>
        <tr>
            <th>{{ __('lease.starts_on', locale: 'en') }} / {{ __('lease.starts_on', locale: 'de') }}</th>
            <td>{{ $lease->starts_on->copy()->locale('en')->isoFormat('LL') }} / {{ $lease->starts_on->copy()->locale('de')->isoFormat('LL') }}</td>
        </tr>
        <tr>
            <th>{{ __('lease.ends_on', locale: 'en') }} / {{ __('lease.ends_on', locale: 'de') }}</th>
            <td>{{ $lease->ends_on->copy()->locale('en')->isoFormat('LL') }} / {{ $lease->ends_on->copy()->locale('de')->isoFormat('LL') }}</td>
        </tr>
    </table>

    <h2>{{ __('lease.clauses', locale: 'en') }} / {{ __('lease.clauses', locale: 'de') }}</h2>

    <div class="clause">
        <strong>{{ __('lease.notice_period_title', locale: 'en') }} / {{ __('lease.notice_period_title', locale: 'de') }}</strong>
        <span class="lang">EN</span> {{ __('lease.notice_period', locale: 'en') }}<br>
        <span class="lang">DE</span> {{ __('lease.notice_period', locale: 'de') }}
    </div>

    <div class="clause">
        <strong>{{ __('lease.deposit_title', locale: 'en') }} / {{ __('lease.deposit_title', locale: 'de') }}</strong>
        <span class="lang">EN</span> {{ __('lease.deposit', ['amount' => $lease->room->depositFormatted()], 'en') }}<br>
        <span class="lang">DE</span> {{ __('lease.deposit', ['amount' => $lease->room->depositFormatted()], 'de') }}
    </div>

    <div class="clause">
        <strong>{{ __('lease.payment_title', locale: 'en') }} / {{ __('lease.payment_title', locale: 'de') }}</strong>
        <span class="lang">EN</span> {{ __('lease.payment', ['deposit' => $lease->room->depositFormatted(), 'rent' => $lease->room->monthlyRentFormatted(), 'total' => $lease->formattedPaymentTotal()], 'en') }}<br>
        <span class="lang">DE</span> {{ __('lease.payment', ['deposit' => $lease->room->depositFormatted(), 'rent' => $lease->room->monthlyRentFormatted(), 'total' => $lease->formattedPaymentTotal()], 'de') }}
    </div>

    <div class="clause">
        <strong>{{ __('lease.all_inclusive_title', locale: 'en') }} / {{ __('lease.all_inclusive_title', locale: 'de') }}</strong>
        <span class="lang">EN</span> {{ __('lease.all_inclusive', locale: 'en') }}<br>
        <span class="lang">DE</span> {{ __('lease.all_inclusive', locale: 'de') }}
    </div>

    <div class="clause">
        <strong>{{ __('lease.house_rules_title', locale: 'en') }} / {{ __('lease.house_rules_title', locale: 'de') }}</strong>
        <span class="lang">EN</span> {{ __('lease.house_rules', locale: 'en') }}<br>
        <span class="lang">DE</span> {{ __('lease.house_rules', locale: 'de') }}
    </div>

    <div class="clause">
        <strong>{{ __('lease.signature_title', locale: 'en') }} / {{ __('lease.signature_title', locale: 'de') }}</strong>
        <span class="lang">EN</span> {{ __('lease.signature', locale: 'en') }}<br>
        <span class="lang">DE</span> {{ __('lease.signature', locale: 'de') }}
    </div>

    <p class="muted">
        {{ __('lease.generated_at', ['date' => now()->copy()->locale('en')->isoFormat('LL')], 'en') }}
        ·
        {{ __('lease.generated_at', ['date' => now()->copy()->locale('de')->isoFormat('LL')], 'de') }}
    </p>
</body>
</html>
