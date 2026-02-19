<?php

namespace App\Http\Controllers;

use App\Http\Resources\AudioResource;
use App\Models\User;
use App\Queries\Search\SearchAudiosQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchAudiosController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        SearchAudiosQuery   $searchAudiosQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return AudioResource::collection(
            $searchAudiosQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
