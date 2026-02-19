<?php

namespace App\Http\Controllers;

use App\Http\Resources\JournalResource;
use App\Models\User;
use App\Queries\Search\SearchJournalsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchJournalsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SearchJournalsQuery     $searchJournalsQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return JournalResource::collection(
            $searchJournalsQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
