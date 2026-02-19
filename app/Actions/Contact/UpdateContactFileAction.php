<?php

namespace App\Actions\Contact;

use App\Models\Contact;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateContactFileAction
{
    public function execute(
        Contact         $contact,
        UploadedFile    $file,
    ): ?string
    {
        $success = true;
        if ($contact->path) {
            $success = Storage::disk('do')->delete($contact->path);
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

        $contact->path        = $path;
        $contact->imported_at = null;
        $contact->save();

        return $path;
    }
}
