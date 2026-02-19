<?php

namespace App\Actions\Pdf;

use App\Models\Pdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdatePdfFileAction
{
    public function execute(
        Pdf             $pdf,
        UploadedFile    $file,
    ): ?string
    {
        $success = true;
        if ($pdf->path) {
            $success = Storage::disk('do')->delete($pdf->path);
        }

        if (! $success) {
            return null;
        }

        $dir    = config('filesystems.base_path.pdfs');
        $path   = Storage::disk('do')->putFile(
            $dir,
            $file,
            'public',
        );

        if (! $path) {
            return null;
        }

        $pdf->path        = $path;
        $pdf->imported_at = null;
        $pdf->save();

        return $path;
    }
}
