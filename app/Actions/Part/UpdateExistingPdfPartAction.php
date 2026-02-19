<?php

namespace App\Actions\Part;

use App\Models\Part;
use App\Models\PartPdf;
use App\Models\Pdf;
use Illuminate\Support\Facades\Storage;

class UpdateExistingPdfPartAction
{
    public function execute(
        int             $partId,
        int             $partPosition,
        ?string         $partText,
        array           $partPdfs,
    ): void
    {
        $part               = Part::findOrFail($partId);
        $part->position     = $partPosition;
        $part->text         = $partText;
        $part->save();

        $newPdfsData    = [];
        $joinings       = [];
        $existingPdfs   = [];
        $reusedPivotIds = [];

        $position = 0;
        foreach ($partPdfs as $pdf) {
            if (is_null($pdf['id'])) {
                $dir = config('filesystems.base_path.pdfs');
                $path = Storage::disk('do')->putFile(
                    $dir,
                    $pdf['file'],
                    'public',
                );

                if ($path) {
                    $newPdfsData[] = [
                        'name'          => $pdf['name'],
                        'path'          => $path,
                    ];
                } else {
                    $newPdfsData[] = [
                        'name'          => $pdf['name'],
                        'path'          => null,
                    ];
                }

                $joinings[] = [
                    'position' => $position,
                ];
            } else {
                if ($pdf['pivot_id'] !== null) {
                    $reusedPivotIds[] = $pdf['pivot_id'];
                    $pdfPart = PartPdf::findOrFail($pdf['pivot_id']);
                    $pdfPart->position = $position;
                    $pdfPart->save();
                } else {
                    $pdf = Pdf::findOrFail($pdf['id']);
                    $existingPdfs[$pdf->id] = [
                        'position' => $position,
                    ];
                }
            }
            $position++;
        }
        $existingPivotIds = PartPdf::where('part_id', $part->id)->pluck('id')->all();
        $detachedPdfPartIds = array_diff($existingPivotIds, $reusedPivotIds);
        $part->pdfs()->detach($detachedPdfPartIds);
        $part->pdfs()->attach($existingPdfs);
        $part->pdfs()->createMany($newPdfsData, $joinings);
    }
}
