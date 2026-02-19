<?php

namespace App\Http\Controllers;

use App\Http\Resources\ConferenceResource;
use App\Models\User;
use App\Queries\Search\SearchConferencesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchConferencesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SearchConferencesQuery  $searchConferencesQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return ConferenceResource::collection(
            $searchConferencesQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
