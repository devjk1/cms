<?php

namespace App\Http\Controllers;

use App\Http\Resources\AuthorResource;
use App\Models\User;
use App\Queries\Search\SearchAuthorsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchAuthorsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request            $request,
        SearchAuthorsQuery $searchAuthorsQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return AuthorResource::collection(
            $searchAuthorsQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
