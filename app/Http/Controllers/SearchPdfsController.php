<?php

namespace App\Http\Controllers;

use App\Http\Resources\PdfResource;
use App\Models\User;
use App\Queries\Search\SearchPdfsQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchPdfsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        SearchPdfsQuery     $searchPdfsQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return PdfResource::collection(
            $searchPdfsQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
