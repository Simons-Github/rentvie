<?php

namespace App\Actions\Lease;

use App\Enums\LeaseStatus;
use App\Models\Lease;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GenerateLeaseContractAction
{
    public function handle(Lease $lease): Lease
    {
        return DB::transaction(function () use ($lease): Lease {
            $locked = Lease::query()
                ->whereKey($lease->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === LeaseStatus::Sent && $locked->hasContractPdf()) {
                return $locked;
            }

            if ($locked->status !== LeaseStatus::Draft) {
                return $locked;
            }

            $locked->load(['user', 'room.property.district']);

            $disk = (string) config('filesystems.default');
            $path = 'leases/'.$locked->id.'/contract.pdf';
            $pdf = Pdf::loadView('leases.contract', ['lease' => $locked]);

            Storage::disk($disk)->put($path, $pdf->output());

            $locked->update([
                'contract_pdf_disk' => $disk,
                'contract_pdf_path' => $path,
                'status' => LeaseStatus::Sent,
            ]);

            return $locked;
        });
    }
}
