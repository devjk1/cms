<?php

namespace App\Actions\Audio;

use App\Models\Audio;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateAudioFileAction
{
    public function execute(
        Audio           $audio,
        UploadedFile    $file,
    ): ?string
    {
        $success = true;
        if ($audio->path) {
            $success = Storage::disk('do')->delete($audio->path);
        }

        if (! $success) {
            return null;
        }

        $dir    = config('filesystems.base_path.audios');
        $path   = Storage::disk('do')->putFile(
            $dir,
            $file,
            'public',
        );

        if (! $path) {
            return null;
        }

        $audio->path        = $path;
        $audio->imported_at = null;
        $audio->save();

        return $path;
    }
}
