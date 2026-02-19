<?php

namespace App\Http\Controllers\ControlPanel;

use App\Http\Controllers\Controller;
use App\Models\Csv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadDatabaseCsvController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request     $request,
        Csv         $csv,
    ): StreamedResponse
    {
        if (! Gate::allows('export db')) {
            abort(403);
        }

        return Storage::disk('local')->download($csv->path);
    }
}
