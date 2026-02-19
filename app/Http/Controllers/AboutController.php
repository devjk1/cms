<?php

namespace App\Http\Controllers;

use App\Actions\About\StoreAboutAction;
use App\Actions\About\UpdateAboutAction;
use App\Http\Requests\StoreAboutRequest;
use App\Http\Requests\UpdateAboutRequest;
use App\Http\Resources\AboutResource;
use App\Models\About;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    use AuthorizesRequests;

    public function about(): Response
    {
        $about = About::whereNotNull('published_at')->first();

        return Inertia::render('about/About', [
            'about' => $about !== null
                ? AboutResource::make($about->load([
                    'parts.contact',
                    'parts.partType',
                ]))
                : null,
        ]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|RedirectResponse
    {
        $this->authorize('create', About::class);

        $about = About::latest()->first();
        if ($about !== null) {
            return to_route('about.edit', [
                'about' => $about,
            ]);
        }

        return Inertia::render('about/Create', [
            'allowedImageMimeTypes' => config('filesystems.allowed_mime_types.images')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreAboutRequest   $request,
        StoreAboutAction    $storeAboutAction,
    ): RedirectResponse
    {
        $this->authorize('create', About::class);

        $about = $storeAboutAction->execute(
            $request->name,
            $request->editors,
        );

        return to_route('about.show', [
            'about' => $about,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about): Response
    {
        $this->authorize('create', About::class);

        return Inertia::render('about/Show', [
            'about' => AboutResource::make($about->load([
                'parts.contact',
                'parts.partType',
            ])),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about): Response
    {
        $this->authorize('create', About::class);

        return Inertia::render('about/Edit', [
            'about' => AboutResource::make($about->load([
                'parts.contact',
                'parts.partType',
            ])),
            'allowedImageMimeTypes' => config('filesystems.allowed_mime_types.images'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateAboutRequest  $request,
        About               $about,
        UpdateAboutAction   $updateAboutAction,
    ): RedirectResponse
    {
        $this->authorize('create', About::class);

        $about = $updateAboutAction->execute(
            $about,
            $request->name,
            $request->editors,
        );

        return to_route('about.show', [
            'about' => $about,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        //
    }
}
