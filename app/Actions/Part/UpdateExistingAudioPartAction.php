<?php

namespace App\Actions\Part;

use App\Models\Audio;
use App\Models\AudioPart;
use App\Models\Part;
use Illuminate\Support\Facades\Storage;

class UpdateExistingAudioPartAction
{
    public function execute(
        int             $partId,
        int             $partPosition,
        ?string         $partText,
        array           $partAudios,
    ): void
    {
        $part               = Part::findOrFail($partId);
        $part->position     = $partPosition;
        $part->text         = $partText;
        $part->save();

        $newAudiosData  = [];
        $joinings       = [];
        $existingAudios = [];
        $reusedPivotIds = [];

        $position = 0;
        foreach ($partAudios as $audio) {
            if (is_null($audio['id'])) {
                $dir = config('filesystems.base_path.audios');
                $path = Storage::disk('do')->putFile(
                    $dir,
                    $audio['file'],
                    'public',
                );

                if ($path) {
                    $newAudiosData[] = [
                        'name'          => $audio['name'],
                        'path'          => $path,
                    ];
                } else {
                    $newAudiosData[] = [
                        'name'          => $audio['name'],
                        'path'          => null,
                    ];
                }

                $joinings[] = [
                    'position' => $position,
                ];
            } else {
                if ($audio['pivot_id'] !== null) {
                    $reusedPivotIds[] = $audio['pivot_id'];
                    $audioPart = AudioPart::findOrFail($audio['pivot_id']);
                    $audioPart->position = $position;
                    $audioPart->save();
                } else {
                    $audio = Audio::findOrFail($audio['id']);
                    $existingAudios[$audio->id] = [
                        'position' => $position,
                    ];
                }
            }
            $position++;
        }
        $existingPivotIds = AudioPart::where('part_id', $part->id)->pluck('id')->all();
        $detachedAudioPartIds = array_diff($existingPivotIds, $reusedPivotIds);
        $part->audios()->detach($detachedAudioPartIds);
        $part->audios()->attach($existingAudios);
        $part->audios()->createMany($newAudiosData, $joinings);
    }
}
