<?php

namespace App\Actions\Pdf;

use App\Models\Page;
use App\Models\Pdf;
use Illuminate\Support\Facades\Storage;

class StorePdfAction
{
    public function execute(
        Page            $page,
        int             $pdfPartTypeId,
        int             $partPosition,
        ?string         $partText,
        array           $pdfsData,
    ): void
    {
        $part = $page->parts()->create([
            'text'          => $partText,
            'position'      => $partPosition,
            'part_type_id'  => $pdfPartTypeId,
        ]);

        $existingPdfs   = [];
        $newPdfs        = [];
        $joinings       = [];

        $position = 0;
        foreach ($pdfsData as $pdfData) {
            if ($pdfData['id']) {
                $pdf = Pdf::findOrFail($pdfData['id']);
                $existingPdfs[$pdf->id] = [
                    'position' => $position,
                ];
            } else {
                $dir = config('filesystems.base_path.pdfs');
                $path = Storage::disk('do')->putFile(
                    $dir,
                    $pdfData['file'],
                    'public',
                );

                if ($path) {
                    $newPdfs[] = [
                        'name' => $pdfData['name'],
                        'path' => $path,
                    ];
                } else {
                    $newPdfs[] = [
                        'name' => $pdfData['name'],
                        'path' => null,
                    ];
                }

                $joinings[] = [
                    'position' => $position,
                ];
            }
            $position++;
        }

        $part->pdfs()->attach($existingPdfs);
        $part->pdfs()->createMany($newPdfs, $joinings);
    }
}

