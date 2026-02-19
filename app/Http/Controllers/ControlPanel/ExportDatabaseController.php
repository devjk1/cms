<?php

namespace App\Http\Controllers\ControlPanel;

use App\Http\Controllers\Controller;
use App\Jobs\ExportDatabaseJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ExportDatabaseController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): RedirectResponse
    {
        if (! Gate::allows('export db')) {
            abort(403);
        }

        $exportInProgress = $this->exportInProgress();
        if ($exportInProgress) {
            return back()->with('error', 'Export aborted.  CSV upload already in progress.');
        }
        // https://laravel.com/docs/12.x/queues#job-batching
        // split export into multiple jobs on a bus?
        $csv = auth()->user()->csvs()->create();
        ExportDatabaseJob::dispatch($csv);

        return to_route('csvs.index');
    }

    protected function exportInProgress(): bool
    {
        $query = auth()
            ->user()
            ->csvs()
            ->whereNull('failed_at')
            ->whereNull('completed_at')
            ->get();
        return ! $query->isEmpty();
    }
}
