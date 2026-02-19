<?php

namespace App\Actions\Image;

use App\Models\Image;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;

class StoreImageAction
{
    public function execute(
        Page            $page,
        int             $imagePartTypeId,
        int             $partPosition,
        ?string         $partText,
        array           $imagesData,
    ): void
    {
        $part = $page->parts()->create([
            'text'          => $partText,
            'position'      => $partPosition,
            'part_type_id'  => $imagePartTypeId,
        ]);

        $existingImages = [];
        $newImages      = [];
        $joinings       = [];

        $position = 0;
        foreach ($imagesData as $imageData) {
            if ($imageData['id']) {
                $image = Image::findOrFail($imageData['id']);
                $existingImages[$image->id] = [
                    'position'  => $position,
                    'legend'    => $imageData['legend'],
                ];
            } else {
                $dir = config('filesystems.base_path.images');
                $path = Storage::disk('do')->putFile(
                    $dir,
                    $imageData['file'],
                    'public',
                );

                if ($path) {
                    $newImages[] = [
                        'name'      => $imageData['name'],
                        'path'      => $path,
                        'alt'       => $imageData['alt'],
                    ];
                } else {
                    $newImages[] = [
                        'name'      => $imageData['name'],
                        'path'      => null,
                        'alt'       => $imageData['alt'],
                    ];
                }

                $joinings[] = [
                    'position'  => $position,
                    'legend'    => $imageData['legend'],
                ];
            }
            $position++;
        }

        $part->images()->attach($existingImages);
        $part->images()->createMany($newImages, $joinings);
    }
}
