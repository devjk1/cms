<?php

namespace App\Actions\Image;

use App\Models\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateImageFileAction
{
    public function execute(
        Image           $image,
        UploadedFile    $file,
    ): ?string
    {
        $success = true;
        if ($image->path) {
            $success = Storage::disk('do')->delete($image->path);
        }

        if (! $success) {
            return null;
        }

        $dir    = config('filesystems.base_path.images');
        $path   = Storage::disk('do')->putFile(
            $dir,
            $file,
            'public',
        );

        if (! $path) {
            return null;
        }

        $image->path        = $path;
        $image->imported_at = null;
        $image->save();

        return $path;
    }
}
