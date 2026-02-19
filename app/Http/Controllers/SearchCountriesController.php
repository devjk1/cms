<?php

namespace App\Http\Controllers;

use App\Http\Resources\CountryResource;
use App\Models\User;
use App\Queries\Search\SearchCountriesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchCountriesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SearchCountriesQuery    $searchCountriesQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return CountryResource::collection(
            $searchCountriesQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
