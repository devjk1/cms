<?php

namespace App\Http\Controllers;

use App\Actions\Audio\DeleteAudioResetPathAction;
use App\Actions\Audio\UpdateAudioAction;
use App\Http\Requests\DeleteAudioRequest;
use App\Http\Requests\UpdateAudioRequest;
use App\Http\Resources\AudioResource;
use App\Models\Audio;
use App\Queries\Search\SearchAudiosQuery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class AudioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchAudiosQuery   $searchAudiosQuery,
    ): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('audios/Index', [
            'audios' => AudioResource::collection(
                $searchAudiosQuery->execute($request->search)
                    ->latest()
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
            'allowedMimeTypes' => config('filesystems.allowed_mime_types.audios'),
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
    public function show(Audio $audio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Audio $audio): Response
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        return Inertia::render('audios/Edit', [
            'audio' => AudioResource::make($audio),
            'count' => $audio->parts()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateAudioRequest  $request,
        Audio               $audio,
        UpdateAudioAction   $updateAudioAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $updateAudioAction->execute(
            $audio,
            $request->name,
        );

        return to_route('audios.index')->with('notification', "Audio: {$audio->name} was successfully updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        DeleteAudioRequest          $request,
        Audio                       $audio,
        DeleteAudioResetPathAction  $deleteAudioResetPathAction,
    ): RedirectResponse
    {
        if (! Gate::allows('manage files')) {
            abort(403);
        }

        $success = $deleteAudioResetPathAction->execute($audio);

        if (! $success) {
            return back()->with('error', 'Delete failed.  Please try again.');
        }

        return to_route('audios.index')->with('notification', "Audio: {$audio->name} was successfully deleted from storage.");
    }
}
