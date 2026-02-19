<?php

namespace App\Http\Controllers;

use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadPdfController extends Controller
{
    public function __invoke(Request $request, int $pdfId): StreamedResponse
    {
        $pdf = Pdf::findOrFail($pdfId);

        return Storage::disk('do')->download($pdf->path, $pdf->name);
    }
}
