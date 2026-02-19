<?php

namespace App\Actions\Part;

use App\Models\Part;

class DeleteContactPartAction
{
    public function execute(Part $part): void
    {
        $part->contact()->dissociate();
        $part->delete();
    }
}
