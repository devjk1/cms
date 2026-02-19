<?php

namespace App\Actions\Audio;

use App\Models\Audio;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;

class StoreAudioAction
{
    public function execute(
        Page            $page,
        int             $audioPartTypeId,
        int             $partPosition,
        ?string         $partText,
        array           $audiosData,
    ): void
    {
        $part = $page->parts()->create([
            'text'          => $partText,
            'position'      => $partPosition,
            'part_type_id'  => $audioPartTypeId,
        ]);

        $existingAudios = [];
        $newAudios      = [];
        $joinings       = [];

        $position = 0;
        foreach ($audiosData as $audioData) {
            if ($audioData['id']) {
                $audio = Audio::findOrFail($audioData['id']);
                $existingAudios[$audio->id] = [
                    'position' => $position,
                ];
            } else {
                $dir = config('filesystems.base_path.audios');
                $path = Storage::disk('do')->putFile(
                    $dir,
                    $audioData['file'],
                    'public',
                );

                if ($path) {
                    $newAudios[] = [
                        'name' => $audioData['name'],
                        'path' => $path,
                    ];
                } else {
                    $newAudios[] = [
                        'name' => $audioData['name'],
                        'path' => null,
                    ];
                }

                $joinings[] = [
                    'position' => $position,
                ];
            }
            $position++;
        }

        $part->audios()->attach($existingAudios);
        $part->audios()->createMany($newAudios, $joinings);
    }
}
