<?php

namespace App\Actions\Lease;

use App\Enums\LeaseStatus;
use App\Exceptions\LeaseNotSignableException;
use App\Jobs\SendLeaseSignedConfirmationJob;
use App\Models\Lease;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SignLeaseAction
{
    public function handle(Lease $lease, User $user, string $signatureName, string $ip): Lease
    {
        if (! $this->namesMatch($signatureName, $user->name)) {
            throw ValidationException::withMessages([
                'signature_name' => __('dashboard.lease.name_mismatch'),
            ]);
        }

        $signed = DB::transaction(function () use ($lease, $user, $signatureName, $ip): Lease {
            $locked = Lease::query()
                ->whereKey($lease->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->user_id !== $user->id || $locked->status !== LeaseStatus::Sent) {
                throw new LeaseNotSignableException;
            }

            $locked->update([
                'status' => LeaseStatus::Signed,
                'signed_at' => now(),
                'signature_ip' => $ip,
                'signature_name' => $signatureName,
            ]);

            return $locked;
        });

        SendLeaseSignedConfirmationJob::dispatch($signed)->afterCommit();

        return $signed;
    }

    private function namesMatch(string $signatureName, string $accountName): bool
    {
        return Str::lower(Str::squish($signatureName)) === Str::lower(Str::squish($accountName));
    }
}
