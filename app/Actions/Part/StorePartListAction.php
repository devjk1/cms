<?php

namespace App\Actions\Part;

use Illuminate\Database\Eloquent\Collection;

class StorePartListAction
{
    public function execute(
        array           $allPartListsData,
        Collection      $savedParts,
    ): void
    {
        foreach ($allPartListsData as $partListsData) {
            $newPartLists           = [];
            $allPartListItemsData   = [];
            foreach ($partListsData['part_lists'] as $partListData) {
                $newPartLists[] = [
                    'position'  => $partListData['position'],
                ];
                $allPartListItemsData[] = [
                    'part_list_position'    => $partListData['position'],
                    'part_list_items'       => $partListData['partListItems'],
                ];
            }
            $part = $savedParts->where('position', $partListsData['part_position'])->first();
            $savedPartLists = $part->partLists()->createMany($newPartLists);

            foreach ($allPartListItemsData as $partListItemsData) {
                $newPartListItems = [];
                foreach ($partListItemsData['part_list_items'] as $partListItemData) {
                    $newPartListItems[] = [
                        'position'  => $partListItemData['position'],
                        'text'      => $partListItemData['text'],
                    ];
                }
                $partList = $savedPartLists->where('position', $partListItemsData['part_list_position'])->first();
                $partList->partListItems()->createMany($newPartListItems);
            }
        }
    }
}
