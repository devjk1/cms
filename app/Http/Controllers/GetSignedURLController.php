<?php

namespace App\Http\Controllers;

use App\Enums\ContentTypes;
use App\Enums\PartTypes;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GetSignedURLController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        Gate::allowIf(fn (User $user) => $user->can('create pages'));

        $request->validate([
            'editor_type' => [Rule::enum(PartTypes::class)->only([
                PartTypes::AUDIO,
                PartTypes::PDF,
                PartTypes::IMAGE,
            ])],
        ]);

        $maxFileSize = match ($request->input('editor_type')) {
            'audio' => Config::get('filesystems.max_file_size.audios'),
            'pdf'   => Config::get('filesystems.max_file_size.pdfs'),
            'image' => Config::get('filesystems.max_file_size.images'),
        };
        $subdirectory = match ($request->input('editor_type')) {
            'audio' => Config::get('filesystems.base_path.audios'),
            'pdf'   => Config::get('filesystems.base_path.pdfs'),
            'image' => Config::get('filesystems.base_path.images'),
        };

        $request->validate([
            'content_size' => "required|int|max:{$maxFileSize}",
            'content_type' => [Rule::enum(ContentTypes::class)->only([
                ContentTypes::AUDIO_AAC,
                ContentTypes::AUDIO_MIDI,
                ContentTypes::AUDIO_X_MIDI,
                ContentTypes::AUDIO_MP4,
                ContentTypes::AUDIO_MPEG,
                ContentTypes::AUDIO_WAV,
                ContentTypes::AUDIO_WEBM,
                ContentTypes::APPLICATION_PDF,
                ContentTypes::TEXT_CSV,
                ContentTypes::IMAGE_GIF,
                ContentTypes::IMAGE_JPEG,
                ContentTypes::IMAGE_PNG,
                ContentTypes::IMAGE_WEBP,
            ])],
        ]);

        $path = $subdirectory . hash('sha256', (string) Str::uuid());
        $tempUploadUrl = Storage::temporaryUploadUrl(
            $path,
            now()->addMinutes((int) config('filesystems.disks.do.temp_url_expire_time')),
        );

        return response()->json([
            'key'       => $path,
            'url'       => $tempUploadUrl['url'],
            'headers'   => $tempUploadUrl['headers'],
        ], 201);
    }
}
