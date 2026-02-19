<?php

namespace App\Actions\Part;

use App\Models\Part;

class DeletePartListAction
{
    public function execute(Part $part)
    {
        foreach ($part->partLists as $partList) {
            $partList->partListItems()->delete();
        }
        $part->partLists()->delete();
        $part->delete();
    }
}
