<?php

namespace App\Http\Controllers;

use App\Http\Resources\ImageResource;
use App\Models\User;
use App\Queries\Search\SearchImagesQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchImagesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request             $request,
        SearchImagesQuery   $searchImagesQuery,
    )
    {
        Gate::allowIf(fn (User $user) => $user->can('search'));

        return ImageResource::collection(
            $searchImagesQuery->execute($request->search)
                ->limit(10)
                ->get()
        );
    }
}
