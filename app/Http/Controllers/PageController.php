<?php

namespace App\Http\Controllers;

use App\Actions\Page\StorePageAction;
use App\Actions\Page\UpdatePageAction;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Http\Resources\PageResource;
use App\Http\Resources\PageWithDatesResource;
use App\Http\Resources\SourceTypeResource;
use App\Models\Page;
use App\Models\SourceType;
use App\Queries\Search\SearchPagesQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchPagesQuery    $searchPagesQuery,
    ): Response
    {
        $this->authorize('viewAny', Page::class);

        return Inertia::render('pages/Index', [
            'pages'     => PageWithDatesResource::collection(
                $searchPagesQuery->execute(
                    $request->user(),
                    $request->search,
                    $request->searchTag,
                )
                    ->with('user')
                    ->latest('updated_at')
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search'    => $request->search,
            'searchTag' => $request->searchTag,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Page::class);

        return Inertia::render('pages/Create', [
            'showDifferentCitationColors' => true,
            'source_types' => SourceTypeResource::collection(
                SourceType::whereIn('id', Config::get('sourceTypes'))->get()
            ),
            'allowedAudioMimeTypes' => config('filesystems.allowed_mime_types.audios'),
            'allowedPdfMimeTypes'   => config('filesystems.allowed_mime_types.pdfs'),
            'allowedImageMimeTypes' => config('filesystems.allowed_mime_types.images'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StorePageRequest    $request,
        StorePageAction     $storePageAction,
    ): RedirectResponse
    {
        $this->authorize('create', Page::class);

        $page = $storePageAction->execute(
            $request->user(),
            $request->name,
            $request->seo,
            $request->editors,
            $request->citations,
            $request->tags,
        );

        return to_route('pages.show', [
            'page' => $page,
        ])->with('notification', "An unpublished Page '{$page->name}' has been created");
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page): Response
    {
        $this->authorize('view', $page);

        return Inertia::render('pages/Show', [
            'page' => PageResource::make($page->load([
                'user',
                'tags',
                'parts.partType',
                'parts.partLists.partListItems',
                'parts.audios',
                'parts.pdfs',
                'parts.images',
                'citations.source.authors',
                'citations.source.editors',
                'citations.source.sourceType',
                'citations.source.sourceStatuses',
                'citations.source.journal',
                'citations.source.publisher',
                'citations.source.location.city',
                'citations.source.location.state',
                'citations.source.location.country',
                'citations.source.conference',
            ])),
            'showDifferentCitationColors' => false,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page): Response
    {
        $this->authorize('update', $page);

        return Inertia::render('pages/Edit', [
            'page' => PageResource::make($page->load([
                'user',
                'tags',
                'parts.partType',
                'parts.partLists.partListItems',
                'parts.audios',
                'parts.pdfs',
                'parts.images',
                'citations.source.authors',
                'citations.source.editors',
                'citations.source.sourceType',
                'citations.source.sourceStatuses',
                'citations.source.journal',
                'citations.source.publisher',
                'citations.source.location.city',
                'citations.source.location.state',
                'citations.source.location.country',
                'citations.source.conference',
            ])),
            'showDifferentCitationColors' => true,
            'source_types' => SourceTypeResource::collection(
                SourceType::whereIn('id', Config::get('sourceTypes'))->get()
            ),
            'allowedAudioMimeTypes' => config('filesystems.allowed_mime_types.audios'),
            'allowedPdfMimeTypes'   => config('filesystems.allowed_mime_types.pdfs'),
            'allowedImageMimeTypes' => config('filesystems.allowed_mime_types.images'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdatePageRequest   $request,
        Page                $page,
        UpdatePageAction    $updatePageAction,
    ): RedirectResponse
    {
        $this->authorize('update', $page);

        $page = $updatePageAction->execute(
            $request->user(),
            $page,
            $request->name,
            $request->seo,
            $request->editors,
            $request->citations,
            $request->tags,
        );

        return to_route('pages.show', [
            'page' => $page,
        ])->with('notification', "The Page '{$page->name}' has been updated");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        //
    }
}
