<?php

namespace App\Http\Controllers;

use App\Http\Resources\PageResource;
use App\Queries\Search\SearchPagesQuery;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        SearchPagesQuery    $searchPagesQuery,
    ): Response
    {
        return Inertia::render('Home', [
            'pages'     => PageResource::collection(
                $searchPagesQuery->execute(
                    $request->user(),
                    $request->search,
                    $request->searchTag,
                )
                    ->with([
                        'user',
                        'parts',
                    ])
                    ->latest()
                    ->paginate(10)
                    ->withQueryString()
            ),
            'search'    => $request->search,
            'searchTag' => $request->searchTag,
        ]);
    }
}
