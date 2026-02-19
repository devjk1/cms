<?php

namespace App\Http\Controllers;

use App\Http\Resources\PublisherResource;
use App\Models\User;
use App\Queries\Search\SearchPublishersQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchPublishersController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SearchPublishersQuery   $searchPublishersQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return PublisherResource::collection(
            $searchPublishersQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
