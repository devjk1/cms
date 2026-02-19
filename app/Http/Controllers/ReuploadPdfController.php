<?php

namespace App\Http\Controllers;

use App\Actions\Pdf\UpdatePdfFileAction;
use App\Http\Requests\UpdatePdfFileRequest;
use App\Models\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReuploadPdfController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        UpdatePdfFileRequest    $request,
        Pdf                     $pdf,
        UpdatePdfFileAction     $updatePdfFileAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $path = $updatePdfFileAction->execute(
            $pdf,
            $request->file,
        );

        if (! $path) {
            return back()->with('error', 'Reupload failed.  Please try again.');
        }

        return to_route('pdfs.index')->with('notification', "PDF: {$pdf->name} was successfully reuploaded.");
    }
}
