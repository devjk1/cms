<?php

namespace App\Actions\Part;

use App\Models\Part;

class DeleteDefaultPartAction
{
    public function execute(Part $part)
    {
        $part->delete();
    }
}
