<?php

namespace App\Http\Controllers;

use App\Actions\Conference\UpdateExistingConferenceAction;
use App\Http\Requests\UpdateConferenceRequest;
use App\Http\Resources\ConferenceResource;
use App\Models\Conference;
use App\Queries\Search\SearchConferencesQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConferenceController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request                 $request,
        SearchConferencesQuery  $searchConferencesQuery,
    ): Response
    {
        $this->authorize('viewAny', Conference::class);

        return Inertia::render('conferences/Index', [
            'conferences' => ConferenceResource::collection(
                $searchConferencesQuery->execute($request->search)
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
    public function show(Conference $conference)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conference $conference): Response
    {
        $this->authorize('update', $conference);

        return Inertia::render('conferences/Edit', [
            'conference' => ConferenceResource::make($conference),
            'count' => $conference->sources()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateConferenceRequest         $request,
        Conference                      $conference,
        UpdateExistingConferenceAction  $updateExistingConferenceAction,
    ): RedirectResponse
    {
        $this->authorize('update', $conference);

        $updateExistingConferenceAction->execute(
            $conference,
            $request['name'],
            $request['volume'],
            $request['issue_number'],
        );

        return to_route('conferences.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conference $conference)
    {
        //
    }
}
