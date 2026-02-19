<?php

namespace App\Http\Controllers;

use App\Http\Resources\LocationResource;
use App\Models\User;
use App\Queries\Search\SearchLocationsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchLocationsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SearchLocationsQuery    $searchLocationsQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return LocationResource::collection(
            $searchLocationsQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
