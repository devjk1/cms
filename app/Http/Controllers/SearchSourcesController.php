<?php

namespace App\Http\Controllers;

use App\Http\Resources\SourceResource;
use App\Models\User;
use App\Queries\Search\SearchSourcesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchSourcesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        SearchSourcesQuery $searchSourcesQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return SourceResource::collection(
            $searchSourcesQuery->execute($request->search)
                ->with([
                    'authors',
                    'editors',
                    'sourceType',
                    'sourceStatuses',
                    'publisher',
                    'journal',
                    'location.city',
                    'location.state',
                    'location.country',
                    'conference',
                ])
                ->limit(10)
                ->get()
        );
    }
}
