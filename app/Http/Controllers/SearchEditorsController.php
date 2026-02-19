<?php

namespace App\Http\Controllers;

use App\Http\Resources\EditorResource;
use App\Models\User;
use App\Queries\Search\SearchEditorsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchEditorsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        SearchEditorsQuery  $searchEditorsQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return EditorResource::collection(
            $searchEditorsQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
