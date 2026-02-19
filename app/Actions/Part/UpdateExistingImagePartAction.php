<?php

namespace App\Actions\Part;

use App\Models\Image;
use App\Models\ImagePart;
use App\Models\Part;
use Illuminate\Support\Facades\Storage;

class UpdateExistingImagePartAction
{
    public function execute(
        int         $partId,
        int         $partPosition,
        ?string     $partText,
        array       $partImages,
    ): void
    {
        $part               = Part::findOrFail($partId);
        $part->position     = $partPosition;
        $part->text         = $partText;
        $part->save();

        $newImagesData  = [];
        $joinings       = [];
        $existingImages = [];
        $reusedPivotIds = [];

        $position = 0;
        foreach ($partImages as $image) {
            if (is_null($image['id'])) {
                $dir = config('filesystems.base_path.images');
                $path = Storage::disk('do')->putFile(
                    $dir,
                    $image['file'],
                    'public',
                );

                if ($path) {
                    $newImagesData[] = [
                        'name'          => $image['name'],
                        'path'          => $path,
                        'alt'           => $image['alt'],
                    ];
                } else {
                    $newImagesData[] = [
                        'name'          => $image['name'],
                        'path'          => null,
                        'alt'           => $image['alt'],
                    ];
                }

                $joinings[] = [
                    'position'  => $position,
                    'legend'    => $image['legend'],
                ];
            } else {
                if ($image['pivot_id'] !== null) {
                    $reusedPivotIds[] = $image['pivot_id'];
                    $imagePart = ImagePart::findOrFail($image['pivot_id']);
                    $imagePart->position    = $position;
                    $imagePart->legend      = $image['legend'];
                    $imagePart->save();
                } else {
                    $image = Image::findOrFail($image['id']);
                    $existingImages[$image->id] = [
                        'position'  => $position,
                        'legend'    => $image['legend'],
                    ];
                }
            }
            $position++;
        }
        $existingPivotIds = ImagePart::where('part_id', $part->id)->pluck('id')->all();
        $detachedImagePartIds = array_diff($existingPivotIds, $reusedPivotIds);
        $part->images()->detach($detachedImagePartIds);
        $part->images()->attach($existingImages);
        $part->images()->createMany($newImagesData, $joinings);
    }
}
