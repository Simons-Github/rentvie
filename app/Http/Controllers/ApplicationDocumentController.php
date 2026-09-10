<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDocument;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationDocumentController extends Controller
{
    public function show(ApplicationDocument $applicationDocument): StreamedResponse
    {
        $this->authorize('view', $applicationDocument);

        abort_unless(Storage::disk($applicationDocument->disk)->exists($applicationDocument->path), 404);

        return Storage::disk($applicationDocument->disk)->download(
            $applicationDocument->path,
            $applicationDocument->original_name,
        );
    }
}
