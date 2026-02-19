<?php

namespace App\Http\Controllers;

use App\Http\Resources\StateResource;
use App\Models\User;
use App\Queries\Search\SearchStatesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchStatesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        SearchStatesQuery   $searchStatesQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));
        // append state only
        return StateResource::collection(
            $searchStatesQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
