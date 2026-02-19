<?php

namespace App\Http\Controllers;

use App\Actions\Pdf\DeletePdfResetPathAction;
use App\Actions\Pdf\UpdatePdfAction;
use App\Http\Requests\DeletePdfRequest;
use App\Http\Requests\UpdatePdfRequest;
use App\Http\Resources\PdfResource;
use App\Models\Pdf;
use App\Queries\Search\SearchPdfsQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PdfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchPdfsQuery     $searchPdfsQuery,
    ): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('pdfs/Index', [
            'pdfs' => PdfResource::collection(
                $searchPdfsQuery->execute($request->search)
                    ->latest()
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
            'allowedMimeTypes' => config('filesystems.allowed_mime_types.pdfs'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pdf $pdf): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('pdfs/Edit', [
            'pdf'   => PdfResource::make($pdf),
            'count' => $pdf->parts()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdatePdfRequest    $request,
        Pdf                 $pdf,
        UpdatePdfAction     $updatePdfAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $updatePdfAction->execute(
            $pdf,
            $request->name,
        );

        return to_route('pdfs.index')->with('notification', "File: {$pdf->name} was successfully updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        DeletePdfRequest            $request,
        Pdf                         $pdf,
        DeletePdfResetPathAction    $deletePdfResetPathAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $success = $deletePdfResetPathAction->execute($pdf);

        if (! $success) {
            return back()->with('error', 'Delete failed.  Please try again.');
        }

        return to_route('pdfs.index')->with('notification', "File: {$pdf->name} was successfully deleted from storage.");
    }
}
