<?php

namespace App\Actions\Pdf;

use App\Models\Pdf;
use Illuminate\Support\Facades\Storage;

class DeletePdfResetPathAction
{
    public function execute(Pdf $pdf): bool
    {
        if (! $pdf->path) {
            return false;
        }

        $success = Storage::disk('do')->delete($pdf->path);
        if (! $success) {
            return false;
        }

        $pdf->path = null;
        $pdf->save();

        return true;
    }
}
