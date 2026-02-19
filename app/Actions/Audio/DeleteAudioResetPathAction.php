<?php

namespace App\Actions\Audio;

use App\Models\Audio;
use Illuminate\Support\Facades\Storage;

class DeleteAudioResetPathAction
{
    public function execute(Audio $audio): bool
    {
        if (! $audio->path) {
            return false;
        }

        $success = Storage::disk('do')->delete($audio->path);
        if (! $success) {
            return false;
        }

        $audio->path = null;
        $audio->save();

        return true;
    }
}
