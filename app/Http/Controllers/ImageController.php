<?php

namespace App\Http\Controllers;

use App\Actions\Image\DeleteImageResetPathAction;
use App\Actions\Image\UpdateImageAction;
use App\Http\Requests\DeleteImageRequest;
use App\Http\Requests\UpdateImageRequest;
use App\Http\Resources\ImageResource;
use App\Models\Image;
use App\Queries\Search\SearchImagesQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchImagesQuery   $searchImagesQuery,
    ): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('images/Index', [
            'images' => ImageResource::collection(
                $searchImagesQuery->execute($request->search)
                    ->latest()
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
            'allowedMimeTypes' => config('filesystems.allowed_mime_types.images'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Image $image)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Image $image): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('images/Edit', [
            'image' => ImageResource::make($image),
            'count' => $image->parts()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateImageRequest $request,
        Image $image,
        UpdateImageAction $updateImageAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $updateImageAction->execute(
            $image,
            $request->name,
            $request->alt,
        );

        return to_route('images.index')->with('notification', "Image: {$image->name} was successfully updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        DeleteImageRequest          $request,
        Image                       $image,
        DeleteImageResetPathAction  $deleteImageResetPathAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $success = $deleteImageResetPathAction->execute($image);

        if (! $success) {
            return back()->with('error', 'Delete failed.  Please try again.');
        }

        return to_route('images.index')->with('notification', "Image: {$image->name} was successfully deleted from storage.");
    }
}
