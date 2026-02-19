<?php

namespace App\Http\Controllers;

use App\Actions\Audio\UpdateAudioFileAction;
use App\Http\Requests\UpdateAudioFileRequest;
use App\Models\Audio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReuploadAudioController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        UpdateAudioFileRequest  $request,
        Audio                   $audio,
        UpdateAudioFileAction   $updateAudioFileAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $path = $updateAudioFileAction->execute(
            $audio,
            $request->file,
        );

        if (! $path) {
            return back()->with('error', 'Reupload failed.  Please try again.');
        }

        return to_route('audios.index')->with('notification', "Audio: {$audio->name} was successfully reuploaded.");
    }
}
