<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadImageController extends Controller
{
    public function __invoke(Request $request, int $imageId): StreamedResponse
    {
        $image = Image::findOrFail($imageId);

        return Storage::disk('do')->download($image->path, $image->name);
    }
}
