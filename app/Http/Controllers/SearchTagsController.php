<?php

namespace App\Http\Controllers;

use App\Http\Resources\TagResource;
use App\Queries\Search\SearchTagsQuery;
use Illuminate\Http\Request;

class SearchTagsController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request                 $request,
        SearchTagsQuery         $searchTagsQuery,
    )
    {
        return TagResource::collection(
            $searchTagsQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
