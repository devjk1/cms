<?php

namespace App\Http\Controllers;

use App\Actions\Image\UpdateImageFileAction;
use App\Http\Requests\UpdateImageFileRequest;
use App\Models\Image;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReuploadImageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        UpdateImageFileRequest $request,
        Image                  $image,
        UpdateImageFileAction  $updateImageFileAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $path = $updateImageFileAction->execute(
            $image,
            $request->file,
        );

        if (! $path) {
            return back()->with('error', 'Reupload failed.  Please try again.');
        }

        return to_route('images.index')->with('notification', "Image: {$image->name} was successfully reuploaded.");
    }
}
