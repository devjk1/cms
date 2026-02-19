<?php

namespace App\Actions\Contact;

use App\Models\Contact;
use Illuminate\Support\Facades\Storage;

class DeleteContactResetPathAction
{
    public function execute(Contact $contact): bool
    {
        if (! $contact->path) {
            return false;
        }

        $success = Storage::disk('do')->delete($contact->path);
        if (! $success) {
            return false;
        }

        $contact->path = null;
        $contact->save();

        return true;
    }
}
