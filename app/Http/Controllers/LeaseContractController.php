<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeaseContractController extends Controller
{
    public function show(Lease $lease): StreamedResponse
    {
        $this->authorize('view', $lease);

        abort_unless($lease->hasContractPdf(), 404);
        abort_unless(Storage::disk($lease->contract_pdf_disk)->exists($lease->contract_pdf_path), 404);

        $filename = 'rentvie-lease-'.$lease->id.'.pdf';

        return Storage::disk($lease->contract_pdf_disk)->response(
            $lease->contract_pdf_path,
            $filename,
            ['Content-Type' => 'application/pdf'],
            request()->boolean('download') ? 'attachment' : 'inline',
        );
    }
}
