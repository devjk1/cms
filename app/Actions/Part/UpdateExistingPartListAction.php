<?php

namespace App\Actions\Part;

use App\Models\Part;
use App\Models\PartList;
use App\Models\PartListItem;
use Illuminate\Support\Arr;

class UpdateExistingPartListAction
{
    public function execute(
        int             $partId,
        int             $partPosition,
        ?string         $partText,
        array           $partLists,
    ): void
    {
        $part           = Part::findOrFail($partId);
        $part->position = $partPosition;
        $part->text     = $partText;
        $part->save();
        // delete partList if ID does not exist in request data
        $requestPartListIds = Arr::keyBy($partLists, 'id');
        foreach ($part->partLists as $existingPartList) {
            if (! array_key_exists($existingPartList->id, $requestPartListIds)) {
                $existingPartList->partListItems()->delete();
                $existingPartList->delete();
            }
        }

        foreach ($partLists as $partList) {
            if (is_null($partList['id'])) {
                $newPartList = $part->partLists()->create(['position'  => $partList['position']]);

                $newPartListItems = [];
                foreach ($partList['partListItems'] as $partListItemData) {
                    $newPartListItems[] = [
                        'position'  => $partListItemData['position'],
                        'text'      => $partListItemData['text'],
                    ];
                }
                $newPartList->partListItems()->createMany($newPartListItems);
                $newPartList->part()->associate($newPartList);
            } else {
                $existingPartList = PartList::findOrFail($partList['id']);
                $existingPartList->position = $partList['position'];
                $existingPartList->save();

                $requestPartListItemIds = Arr::keyBy($partList['partListItems'], 'id');
                foreach ($existingPartList->partListItems as $existingPartListItem) {
                    if (! array_key_exists($existingPartListItem->id, $requestPartListItemIds)) {
                        $existingPartListItem->delete();
                    }
                }

                $newPartListItems = [];
                foreach ($partList['partListItems'] as $partListItem) {
                    if (! is_null($partListItem['id'])) {
                        $existingPartListItem = PartListItem::findOrFail($partListItem['id']);
                        $existingPartListItem->position = $partListItem['position'];
                        $existingPartListItem->text     = $partListItem['text'];
                        $existingPartListItem->save();
                    } else {
                        $newPartListItems[] = [
                            'position'  => $partListItem['position'],
                            'text'      => $partListItem['text'],
                        ];
                    }
                }
                $existingPartList->partListItems()->createMany($newPartListItems);
                $existingPartList->save();
            }
        }
    }
}
