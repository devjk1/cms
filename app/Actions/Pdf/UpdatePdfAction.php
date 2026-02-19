<?php

namespace App\Actions\Pdf;

use App\Models\Pdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdatePdfAction
{
    public function execute(
        Pdf     $pdf,
        string  $name,
    ): void
    {
        $pdf->name = $name;
        $pdf->save();
    }
}
