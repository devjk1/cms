<?php

namespace App\Http\Controllers\ControlPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportDatabaseRequest;
use App\Jobs\ImportDatabaseJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ImportDatabaseController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ImportDatabaseRequest $request): RedirectResponse
    {
        if (! Gate::allows('import db')) {
            abort(403);
        }

        $importInProgress = $this->importInProgress();
        if ($importInProgress) {
            return back()->with('error', 'Import aborted.  CSV import already in progress.');
        }

        $fileName       = now()->toDateTimeLocalString() . "-tmp.csv";
        $uploadSuccess  = Storage::disk('local')->put($fileName, $request->csv->get());
        if (! $uploadSuccess) {
            return back()->with('error', 'Failed to store uploaded CSV.');
        }

        $importTransaction = auth()->user()->importTransactions()->create(['file_name' => $fileName]);
        ImportDatabaseJob::dispatch($importTransaction);

        return to_route('import-transactions.index');
    }

    protected function importInProgress(): bool
    {
        $query = auth()
            ->user()
            ->importTransactions()
            ->whereNull('failed_at')
            ->whereNull('completed_at')
            ->get();
        return ! $query->isEmpty();
    }
}
