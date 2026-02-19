<?php

namespace App\Http\Controllers;

use App\Models\Audio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadAudioController extends Controller
{
    public function __invoke(Request $request, int $audioId): StreamedResponse
    {
        $audio = Audio::findOrFail($audioId);

        return Storage::disk('do')->download($audio->path, $audio->name);
    }
}
