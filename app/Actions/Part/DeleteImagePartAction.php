<?php

namespace App\Actions\Part;

use App\Models\Part;

class DeleteImagePartAction
{
    public function execute(Part $part)
    {
        $part->images()->detach();
        $part->delete();
    }
}
