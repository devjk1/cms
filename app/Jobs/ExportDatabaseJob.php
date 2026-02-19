<?php

namespace App\Jobs;

use App\Actions\Database\ExportDatabaseAction;
use App\Models\Csv;
use App\Notifications\ExportDatabaseCompleted;
use App\Notifications\ExportDatabaseFailed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class ExportDatabaseJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;
    /**
     * Create a new job instance.
     */
    public function __construct(protected Csv $csv)
    {}

    /**
     * Execute the job.
     */
    public function handle(ExportDatabaseAction $exportDatabaseAction): void
    {
        $path = $exportDatabaseAction->execute();
        if ($path) {
            $this->csv->completed_at    = now();
            $this->csv->path            = $path;
            $this->csv->save();

            $this->csv->user->notify(new ExportDatabaseCompleted($this->csv->id));
        } else {
            $this->release();
        }
    }

    public function failed(?Throwable $exception): void
    {
        $this->csv->failed_at = now();
        $this->csv->save();

        $this->csv->user->notify(new ExportDatabaseFailed($this->csv->id));
    }
}
