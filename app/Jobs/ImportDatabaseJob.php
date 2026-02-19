<?php

namespace App\Jobs;

use App\Actions\Database\ImportDatabaseAction;
use App\Models\ImportTransaction;
use App\Notifications\ImportDatabaseCompleted;
use App\Notifications\ImportDatabaseFailed;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImportDatabaseJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;
    /**
     * Create a new job instance.
     */
    public function __construct(protected ImportTransaction $importTransaction)
    {}

    /**
     * Execute the job.
     * @throws Exception
     */
    public function handle(ImportDatabaseAction $importDatabaseAction): void
    {
        try {
            DB::transaction(function () use ($importDatabaseAction) {
                $path = Storage::disk('local')->path($this->importTransaction->file_name);
                $importDatabaseAction->execute($path);
                $this->importTransaction->completed_at = now();
                $this->importTransaction->save();
            });

            $this->importTransaction->user->notify(new ImportDatabaseCompleted($this->importTransaction->id));
        } catch (Exception $exception) {
            throw $exception;
        } finally {
            Storage::disk('local')->delete($this->importTransaction->file_name);
        }
    }

    public function failed(?Throwable $exception): void
    {
        $this->importTransaction->failed_at = now();
        $this->importTransaction->save();

        $this->importTransaction->user->notify(new ImportDatabaseFailed($this->importTransaction->id));
    }
}
