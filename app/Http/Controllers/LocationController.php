<?php

namespace App\Http\Controllers;

use App\Actions\Location\UpdateExistingLocationAction;
use App\Http\Requests\UpdateLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use App\Queries\Search\SearchLocationsQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(
        Request                 $request,
        SearchLocationsQuery    $searchLocationsQuery,
    ): Response
    {
        $this->authorize('viewAny', Location::class);

        return Inertia::render('locations/Index', [
            'locations' => LocationResource::collection(
                $searchLocationsQuery->execute($request->search)
                    ->with([
                        'city',
                        'state',
                        'country',
                    ])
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
    public function show(Location $location)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location): Response
    {
        $this->authorize('update', $location);

        return Inertia::render('locations/Edit', [
            'location' => LocationResource::make(
                $location->load([
                    'city',
                    'state',
                    'country',
                ])
            ),
            'count' => $location->sources()->count(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateLocationRequest           $request,
        Location                        $location,
        UpdateExistingLocationAction    $updateExistingLocationAction,
    ): RedirectResponse
    {
        $this->authorize('update', $location);

        $updateExistingLocationAction->execute(
            $location,
            $request['location_city'],
            $request['location_state'],
            $request['location_country'],
        );

        return to_route('locations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        //
    }
}
