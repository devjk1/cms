<?php

namespace App\Http\Controllers;

use App\Actions\Publisher\UpdateExistingPublisherAction;
use App\Http\Requests\UpdatePublisherRequest;
use App\Http\Resources\PublisherResource;
use App\Models\Publisher;
use App\Queries\Search\SearchPublishersQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublisherController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request                 $request,
        SearchPublishersQuery   $searchPublishersQuery,
    ): Response
    {
        $this->authorize('viewAny', Publisher::class);

        return Inertia::render('publishers/Index', [
            'publishers' => PublisherResource::collection(
                $searchPublishersQuery->execute($request->search)
                    ->latest()
                    ->paginate(15)
                    ->withQueryString()
            ),
            'search' => $request->search,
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
    public function show(Publisher $publisher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publisher $publisher): Response
    {
        $this->authorize('update', $publisher);

        return Inertia::render('publishers/Edit', [
            'publisher' => PublisherResource::make($publisher),
            'count' => $publisher->sources()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdatePublisherRequest          $request,
        Publisher                       $publisher,
        UpdateExistingPublisherAction   $updateExistingPublisherAction,
    ): RedirectResponse
    {
        $this->authorize('update', $publisher);

        $updateExistingPublisherAction->execute(
            $publisher,
            $request['name'],
        );

        return to_route('publishers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publisher $publisher)
    {
        //
    }
}
