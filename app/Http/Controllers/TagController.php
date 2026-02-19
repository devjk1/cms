<?php

namespace App\Http\Controllers;

use App\Actions\Tag\StoreTagAction;
use App\Actions\Tag\UpdateExistingTagAction;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use App\Queries\Search\SearchTagsQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request             $request,
        SearchTagsQuery     $searchTagsQuery,
    ): Response
    {
        $this->authorize('viewAny', Tag::class);

        return Inertia::render('tags/Index', [
            'tags' => TagResource::collection(
                $searchTagsQuery->execute($request->search)
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Tag::class);

        return Inertia::render('tags/Create', []);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreTagRequest     $request,
        StoreTagAction      $storeTagAction,
    ): RedirectResponse
    {
        $this->authorize('create', Tag::class);

        $storeTagAction->execute($request['name']);

        return to_route('tags.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag): Response
    {
        $this->authorize('update', $tag);

        return Inertia::render('tags/Edit', [
            'tag' => TagResource::make($tag),
            'count' => $tag->pages()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateTagRequest            $request,
        Tag                         $tag,
        UpdateExistingTagAction     $updateExistingTagAction,
    ): RedirectResponse
    {
        $this->authorize('update', $tag);

        $updateExistingTagAction->execute(
            $tag,
            $request['name'],
        );

        return to_route('tags.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        //
    }
}
