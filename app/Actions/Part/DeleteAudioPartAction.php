<?php

namespace App\Actions\Part;

use App\Models\Part;

class DeleteAudioPartAction
{
    public function execute(Part $part)
    {
        $part->audios()->detach();
        $part->delete();
    }
}
