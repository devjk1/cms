<?php

namespace App\Actions\Audio;

use App\Models\Audio;

class UpdateAudioAction
{
    public function execute(
        Audio   $audio,
        string  $name,
    ): void
    {
        $audio->name = $name;
        $audio->save();
    }
}
