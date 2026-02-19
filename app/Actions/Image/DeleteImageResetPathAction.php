<?php

namespace App\Actions\Image;

use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class DeleteImageResetPathAction
{
    public function execute(Image $image): bool
    {
        if (! $image->path) {
            return false;
        }

        $success = Storage::disk('do')->delete($image->path);
        if (! $success) {
            return false;
        }

        $image->path = null;
        $image->save();

        return true;
    }
}
