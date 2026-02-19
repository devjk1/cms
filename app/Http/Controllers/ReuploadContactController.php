<?php

namespace App\Http\Controllers;

use App\Actions\Contact\UpdateContactFileAction;
use App\Http\Requests\UpdateContactFileRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReuploadContactController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        UpdateContactFileRequest    $request,
        Contact                     $contact,
        UpdateContactFileAction     $updateContactFileAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $path = $updateContactFileAction->execute(
            $contact,
            $request->file,
        );

        if (! $path) {
            return back()->with('error', 'Reupload failed.  Please try again.');
        }

        return to_route('contacts.index')->with('notification', "Contact: {$contact->name} was successfully reuploaded.");
    }
}
